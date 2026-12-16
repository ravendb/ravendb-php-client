<?php

namespace tests\RavenDB\Test\Client\BulkInsert;

use RavenDB\Documents\BulkInsert\BulkInsertOptions;
use RavenDB\Exceptions\Documents\BulkInsert\BulkInsertAbortedException;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\Json\MetadataAsDictionary;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class BulkInsertsTest extends RemoteTestBase
{
    public function testSimpleBulkInsertShouldWork(): void
    {
        $this->bulkInsertTest(false);
    }

    public function testSimpleBulkInsertShouldWorkCompressed(): void
    {
        $this->bulkInsertTest(true);
    }

    private function bulkInsertTest(bool $useCompression): void
    {
        $store = $this->getDocumentStore();
        try {
            $options = new BulkInsertOptions();
            $options->setUseCompression($useCompression);

            $bulkInsert = $store->bulkInsert(null, $options);
            foreach (["John Doe", "Jane Doe", "Mega John", "Mega Jane"] as $name) {
                $user = new User();
                $user->setName($name);
                $bulkInsert->store($user);
            }
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $this->assertEquals("John Doe", $session->load(User::class, "users/1-A")->getName());
                $this->assertEquals("Jane Doe", $session->load(User::class, "users/2-A")->getName());
                $this->assertEquals("Mega John", $session->load(User::class, "users/3-A")->getName());
                $this->assertEquals("Mega Jane", $session->load(User::class, "users/4-A")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSendsDocumentsLargerThanOneBatch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            for ($i = 0; $i < 2000; $i++) {
                $user = new User();
                $user->setName(str_repeat("x", 1000));
                $bulkInsert->store($user, "users/" . $i);
            }
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $this->assertEquals(2000, $session->query(User::class)->waitForNonStaleResults()->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testKilledToEarly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User());
            $bulkInsert->abort();

            $this->expectException(BulkInsertAbortedException::class);
            $bulkInsert->store(new User());
        } finally {
            $store->close();
        }
    }

    public function testShouldNotAcceptIdsEndingWithPipeLine(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            try {
                $bulkInsert->store(new User(), "foobars|");
                $this->fail("Should have thrown");
            } catch (UnsupportedOperationException $e) {
                $this->assertEquals("Document ids cannot end with '|', but was called with foobars|", $e->getMessage());
            } finally {
                $bulkInsert->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanModifyMetadataWithBulkInsert(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $user = new User();
            $user->setName("Grisha");
            $bulkInsert->store($user, "users/1", new MetadataAsDictionary(["@expires" => "2099-01-01T00:00:00.0000000Z"]));
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $entity = $session->load(User::class, "users/1");
                $metadata = $session->advanced()->getMetadataFor($entity);
                $this->assertEquals("2099-01-01T00:00:00.0000000Z", $metadata->get("@expires"));
                $this->assertEquals("Users", $metadata->get("@collection"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
