<?php

namespace tests\RavenDB\Test\Client\_EventsTest;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\BeforeDeleteEventArgs;
use RavenDB\Documents\Session\BeforeStoreEventArgs;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class EventsTest extends RemoteTestBase
{
    public function testBeforeStoreListener(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->addBeforeStoreListener(function ($sender, BeforeStoreEventArgs $e) {
                $user = $e->getEntity();
                if ($user instanceof User) {
                    $user->setCount(1000);
                }

                $e->getDocumentMetadata()->put("Nice", "true");
            });

            $newSession = $store->openSession();
            try {
                $user = new User();
                $user->setName("Toli");
                $user->setCount(1);
                $newSession->store($user, "users/1");

                $newSession->advanced()->addBeforeStoreListener(function ($sender, BeforeStoreEventArgs $e) {
                    $user = $e->getEntity();
                    if ($user instanceof User) {
                        $user->setLastName("ravendb");
                    }
                });

                $this->assertCount(1, $newSession->advanced()->whatChanged());
                $newSession->saveChanges();
            } finally {
                $newSession->close();
            }

            $newSession = $store->openSession();
            try {
                $user = $newSession->load(User::class, "users/1");
                $this->assertEquals(1000, $user->getCount());
                $this->assertEquals("ravendb", $user->getLastName());
                $user->setAge(3);
                $newSession->saveChanges();
            } finally {
                $newSession->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testBeforeStoreSessionListenerWithLoadInside(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeStoreListener(function () use ($session) {
                    $session->load(User::class, "users/1");
                });

                $this->storeUser($session, "Bar", "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertUserNames($store, ["users/1" => "Foo", "users/2" => "Bar"]);
        } finally {
            $store->close();
        }
    }

    public function testBeforeStoreSessionListenerWithChangeInside(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeStoreListener(function () use ($session) {
                    $user = $session->load(User::class, "users/1");
                    $user->setName("Grisha");
                });

                $this->storeUser($session, "Bar", "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertUserNames($store, ["users/1" => "Grisha", "users/2" => "Bar"]);
        } finally {
            $store->close();
        }
    }

    public function testBeforeStoreSessionListenerWithStoreInside(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeStoreListener(function () use ($session) {
                    $this->storeUser($session, "Grisha", "users/3");
                });

                $this->storeUser($session, "Bar", "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertUserNames($store, ["users/1" => "Foo", "users/2" => "Bar", "users/3" => "Grisha"]);
        } finally {
            $store->close();
        }
    }

    public function testBeforeDeleteSessionListenerWithDeleteInside(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo", "users/2" => "Bar"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeDeleteListener(function ($sender, BeforeDeleteEventArgs $args) use ($session) {
                    $user2 = $session->load(User::class, "users/2");
                    $args->getSession()->delete($user2);
                });

                $user1 = $session->load(User::class, "users/1");
                $session->delete($user1);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNull($session->load(User::class, "users/1"));
                $this->assertNull($session->load(User::class, "users/2"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testEvictNotSupportedInsideOnBeforeStoreAndOnBeforeDelete(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeStoreListener(function ($sender, BeforeStoreEventArgs $args) use ($session) {
                    $user = $session->load(User::class, "users/1");
                    $this->assertEvictThrows("Cannot Evict entity during OnBeforeStore", fn() => $args->getSession()->evict($user));
                });

                $this->storeUser($session, "Bar", "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeDeleteListener(function ($sender, BeforeDeleteEventArgs $args) use ($session) {
                    $user2 = $session->load(User::class, "users/2");
                    $this->assertEvictThrows("Cannot Evict entity during OnBeforeDelete", fn() => $args->getSession()->evict($user2));
                });

                $user1 = $session->load(User::class, "users/1");
                $session->delete($user1);
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanLoadEntityFromCache(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, ["users/1" => "Foo"]);

            $session = $store->openSession();
            try {
                $session->advanced()->addBeforeStoreListener(function () use ($session) {
                    $user = $session->load(User::class, "users/1");
                    $user->setName("Grisha");
                });

                $this->storeUser($session, "Bar", "users/2");
                $session->saveChanges();

                $numberOfRequests = $session->advanced()->getNumberOfRequests();
                $this->assertEquals(2, $numberOfRequests);

                $session->load(User::class, "users/1");
                $this->assertEquals($numberOfRequests, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store, array $namesById): void
    {
        $session = $store->openSession();
        try {
            foreach ($namesById as $id => $name) {
                $this->storeUser($session, $name, $id);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function storeUser(DocumentSessionInterface $session, string $name, string $id): void
    {
        $user = new User();
        $user->setName($name);
        $session->store($user, $id);
    }

    private function assertUserNames(DocumentStoreInterface $store, array $namesById): void
    {
        $session = $store->openSession();
        try {
            foreach ($namesById as $id => $name) {
                $user = $session->load(User::class, $id);
                $this->assertNotNull($user);
                $this->assertEquals($name, $user->getName());
            }
        } finally {
            $session->close();
        }
    }

    private function assertEvictThrows(string $expectedMessage, Closure $evict): void
    {
        try {
            $evict();
            $this->fail("Expected IllegalStateException");
        } catch (IllegalStateException $exception) {
            $this->assertEquals($expectedMessage, $exception->getMessage());
        }
    }
}
