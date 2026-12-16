<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Revisions\RevertRevisionsByIdOperation;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22456Test extends RemoteTestBase
{
    public function testRevertByDocumentEP(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeWithForcedRevisions($store, ["Users/1-A" => "Shahar1", "Users/2-B" => "Shahar2"]);

            $user1RevertCv = self::revisionChangeVector($store, "Users/1-A", 5);

            $store->operations()->send(new RevertRevisionsByIdOperation("Users/1-A", $user1RevertCv));

            $session = $store->openSession();
            try {
                $this->assertEquals("Shahar1_4", $session->load(User::class, "Users/1-A")->getName());
                $this->assertEquals("Shahar2_9", $session->load(User::class, "Users/2-B")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testRevertByDocumentEpMultipleDocs(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeWithForcedRevisions($store, [
                "Users/1-A" => "Shahar1",
                "Users/2-B" => "Shahar2",
                "Companies/1-A" => "RavenDB1",
                "Companies/2-B" => "RavenDB2",
            ]);

            $user1RevertCv = self::revisionChangeVector($store, "Users/1-A", 5);
            $company1RevertCv = self::revisionChangeVector($store, "Companies/1-A", 5);

            $store->operations()->send(new RevertRevisionsByIdOperation([
                "Users/1-A" => $user1RevertCv,
                "Companies/1-A" => $company1RevertCv,
            ]));

            $session = $store->openSession();
            try {
                $this->assertEquals("Shahar1_4", $session->load(User::class, "Users/1-A")->getName());
                $this->assertEquals("RavenDB1_4", $session->load(User::class, "Companies/1-A")->getName());
                $this->assertEquals("Shahar2_9", $session->load(User::class, "Users/2-B")->getName());
                $this->assertEquals("RavenDB2_9", $session->load(User::class, "Companies/2-B")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testRevertByDocumentEpFail(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeWithForcedRevisions($store, ["Users/1-A" => "Shahar1", "Users/2-B" => "Shahar2"]);

            $user2RevertCv = self::revisionChangeVector($store, "Users/2-B", 5);

            try {
                $store->operations()->send(new RevertRevisionsByIdOperation("Users/1-A", "A:253-jyJQ+3eQ5kuHIGZ+aqSVow"));
                $this->fail("Expected RavenException");
            } catch (RavenException $e) {
                $this->assertStringContainsString("Revision with the cv \"A:253-jyJQ+3eQ5kuHIGZ+aqSVow\" doesn't exist (id: 'Users/1-A')", $e->getMessage());
            }

            try {
                $store->operations()->send(new RevertRevisionsByIdOperation("Users/1-A", $user2RevertCv));
                $this->fail("Expected RavenException");
            } catch (RavenException $e) {
                $this->assertStringContainsString("Revision with the cv \"" . $user2RevertCv . "\" doesn't belong to the doc \"Users/1-A\" but to the doc \"Users/2-B\"", $e->getMessage());
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(11, $session->advanced()->revisions()->getCountFor("Users/1-A"));
                $this->assertEquals("Shahar1_9", $session->load(User::class, "Users/1-A")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function storeWithForcedRevisions(DocumentStoreInterface $store, array $namesById): void
    {
        for ($i = -1; $i < 10; $i++) {
            $session = $store->openSession();
            try {
                foreach ($namesById as $id => $name) {
                    if ($i < 0) {
                        $user = new User();
                        $user->setName($name);
                        $session->store($user, $id);
                    } else {
                        $session->load(User::class, $id)->setName($name . "_" . $i);
                    }
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                foreach (array_keys($namesById) as $id) {
                    $session->advanced()->revisions()->forceRevisionCreationFor($id);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }
        }
    }

    private static function revisionChangeVector(DocumentStoreInterface $store, string $id, int $index): string
    {
        $session = $store->openSession();
        try {
            return $session->advanced()->revisions()->getMetadataFor($id)[$index]->getString('@change-vector');
        } finally {
            $session->close();
        }
    }
}
