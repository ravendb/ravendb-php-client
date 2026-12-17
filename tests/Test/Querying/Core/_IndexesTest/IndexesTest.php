<?php

namespace tests\RavenDB\Test\Querying\Core\_IndexesTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\DeleteIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetTermsOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\User;

class IndexesTest extends RemoteTestBase
{
    public function testCanPutUpdateAndDeleteMapIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $usersByName = "users/byName";

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("testname");
                $session->store($user, "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName($usersByName);
            $indexDefinition->setMaps(["from user in docs.Users select new { user.name }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $index = $store->maintenance()->send(new GetIndexOperation($usersByName));
            $this->assertEquals($usersByName, $index->getName());

            $indexes = $store->maintenance()->send(new GetIndexesOperation(0, 5));
            $this->assertCount(1, $indexes);

            $store->maintenance()->send(new DeleteIndexOperation($usersByName));
            $this->assertNull($store->maintenance()->send(new GetIndexOperation($usersByName)));
        } finally {
            $store->close();
        }
    }

    public function testCanGetTermsForIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsersAndCreateIndex($store);

            $terms = $store->maintenance()->send(new GetTermsOperation("test", "name", null, 10));
            $terms = $terms->getArrayCopy();
            sort($terms);

            $this->assertCount(10, $terms);
            for ($i = 0; $i < 10; $i++) {
                $this->assertEquals(sprintf("user%03d", $i), $terms[$i]);
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTermsForIndex_WithPaging(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsersAndCreateIndex($store);

            $terms = $store->maintenance()->send(new GetTermsOperation("test", "name", "user009", 10));
            $terms = $terms->getArrayCopy();
            sort($terms);

            $this->assertCount(5, $terms);
            for ($i = 10; $i < 15; $i++) {
                $this->assertEquals(sprintf("user%03d", $i), $terms[$i - 10]);
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsersAndCreateIndex(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 15; $i++) {
                $user = new User();
                $user->setName(sprintf("user%03d", $i));
                $session->store($user);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $indexDefinition = new IndexDefinition();
        $indexDefinition->setName("test");
        $indexDefinition->setMaps(["from doc in docs.Users select new { doc.name }"]);
        $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

        $this->waitForIndexing($store);
    }
}
