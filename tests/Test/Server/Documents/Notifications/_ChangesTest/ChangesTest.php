<?php

namespace tests\RavenDB\Test\Server\Documents\Notifications\_ChangesTest;

use RavenDB\Documents\Changes\DocumentChange;
use RavenDB\Documents\Changes\IndexChange;
use RavenDB\Documents\Commands\DeleteDocumentCommand;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\Employee;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class ChangesTest extends RemoteTestBase
{
    public function testCanGetNotificationAboutDocumentPut(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $errors = [];
            $changes = $store->changes();
            $changes->addOnErrorListener(function ($e) use (&$errors) {
                $errors[] = $e;
            });
            $changes->ensureConnectedNow();

            $observable = $changes->forDocument("users/1");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) > 0;
            }));

            $observable->ensureSubscribedNow();
            $this->assertEmpty($errors);

            /** @var DocumentChange $documentChange */
            $documentChange = $list[0];
            $this->assertEquals("users/1", $documentChange->getId());
            $this->assertTrue($documentChange->getType()->isPut());
            $this->assertNotNull($documentChange->getChangeVector());
            $this->assertEquals("Users", $documentChange->getCollectionName());
            $this->assertEquals("Put on users/1", (string)$documentChange);
        } finally {
            $store->close();
        }
    }

    public function testCanGetAllNotificationAboutDocumentALotOfDocuments(): void
    {
        $store = $this->getDocumentStore();
        try {
            $count = 0;
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forAllDocuments();
            $observable->subscribe(function () use (&$count) {
                $count++;
            });
            $observable->ensureSubscribedNow();

            $docsCount = 5000;
            for ($j = 0; $j < $docsCount / 100; $j++) {
                $session = $store->openSession();
                try {
                    for ($i = 0; $i <= 100; $i++) {
                        $session->store(new User(), "users/");
                    }
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(60), function () use (&$count, $docsCount) {
                return $count >= $docsCount;
            }));
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutDocumentDelete(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forDocument("users/1");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                if ($change->getType()->isDelete()) {
                    $list[] = $change;
                }
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $store->getRequestExecutor()->execute(new DeleteDocumentCommand("users/1"));

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) > 0;
            }));

            $this->assertEquals("users/1", $list[0]->getId());
            $this->assertTrue($list[0]->getType()->isDelete());
        } finally {
            $store->close();
        }
    }

    public function testCanCreateMultipleNotificationsOnSingleConnection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forDocument("users/1");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$list) {
                return count($list) >= 1;
            }));

            $observable = $changes->forDocument("users/2");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$list) {
                return count($list) >= 2;
            }));
            $this->assertEquals("users/2", $list[1]->getId());
        } finally {
            $store->close();
        }
    }

    public function testNotificationOnWrongDatabaseShouldNotCrashServer(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes("does-not-exists");

            try {
                $changes->ensureConnectedNow();
                $this->fail("Expected DatabaseDoesNotExistException");
            } catch (DatabaseDoesNotExistException $e) {
                $this->assertStringContainsString("does-not-exists", $e->getMessage());
            }

            $this->assertNotNull($store->maintenance()->send(new GetStatisticsOperation()));
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutSideBySideIndexReplacement(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forIndex("Users/All");
            $observable->subscribe(function (IndexChange $change) use (&$list) {
                if ($change->getType()->isSideBySideReplace()) {
                    $list[] = $change;
                }
            });
            $observable->ensureSubscribedNow();

            (new UsersIndex())->execute($store);
            $this->waitForIndexing($store);
            $changes->processChanges(Duration::ofSeconds(1));

            $this->assertCount(0, $list);

            (new UsersIndexChanged())->execute($store);
            $this->waitForIndexing($store);

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) > 0;
            }));

            $this->assertEquals("Users/All", $list[0]->getName());
            $this->assertTrue($list[0]->getType()->isSideBySideReplace());
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutDocumentsStartingWith(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forDocumentsStartingWith("users/");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                if ($change->getType()->isPut()) {
                    $list[] = $change->getId();
                }
            });
            $observable->ensureSubscribedNow();

            foreach (["users/1", "differentDocumentPrefix/1", "users/2"] as $id) {
                $session = $store->openSession();
                try {
                    $session->store(new User(), $id);
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) >= 2;
            }));

            $this->assertContains("users/1", $list);
            $this->assertContains("users/2", $list);
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutDocumentsFromCollection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forDocumentsInCollection("users");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                if ($change->getType()->isPut()) {
                    $list[] = $change->getId();
                }
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->store(new Employee(), "employees/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) >= 2;
            }));

            $this->assertEquals(["users/1", "users/2"], $list);
        } finally {
            $store->close();
        }
    }
}
