<?php

namespace tests\RavenDB\Test\Client\Indexing\IndexesTest;

use RavenDB\Constants\DocumentsIndexingFields;
use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Documents\Commands\QueryCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexFieldOptions;
use RavenDB\Documents\Operations\DatabaseStatistics;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\DeleteIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexNamesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetTermsOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Operations\Indexes\ResetIndexOperation;
use RavenDB\Documents\Operations\Indexes\StopIndexingOperation;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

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

            /** @var IndexDefinition $index */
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
            $this->storeUsersAndCreateTestIndex($store, 15);

            $terms = $store->maintenance()->send(new GetTermsOperation("test", "name", null, 10))->getArrayCopy();
            sort($terms);

            $this->assertCount(10, $terms);
            for ($i = 0; $i < 10; $i++) {
                $this->assertEquals(sprintf("user%03d", $i), $terms[$i]);
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTermsForIndexWithPaging(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsersAndCreateTestIndex($store, 15);

            $terms = $store->maintenance()->send(new GetTermsOperation("test", "name", "user009", 10))->getArrayCopy();
            sort($terms);

            $this->assertCount(5, $terms);
            for ($i = 10; $i < 15; $i++) {
                $this->assertEquals(sprintf("user%03d", $i), $terms[$i - 10]);
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryForMetadataAndIndexEntriesOnly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $user = new User();
                    $user->setName("user" . $i);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("test");
            $indexDefinition->setMaps(["from doc in docs.Users select new { doc.name }"]);
            $indexDefinition->setFields(["name" => new IndexFieldOptions()]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $metadataOnly = $this->executeQuery($store, $session, "FROM INDEX 'test'", true, false);
                foreach ($metadataOnly as $item) {
                    $this->assertCount(1, $item);
                    $this->assertArrayHasKey(DocumentsMetadata::KEY, $item);
                }

                $entriesOnly = $this->executeQuery($store, $session, "FROM INDEX 'test' ORDER BY name ASC", false, true);
                for ($i = 0; $i < 5; $i++) {
                    $item = $entriesOnly[$i];

                    $this->assertCount(2, $item);
                    $this->assertEquals("user" . $i, $item["name"]);
                    $this->assertEquals("users/" . ($i + 1) . "-a", $item[DocumentsIndexingFields::DOCUMENT_ID_FIELD_NAME]);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetIndexNames(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index1 = new Users_ByName();
            $index2 = new Posts_ByTitleAndContent();
            $index1->execute($store);
            $index2->execute($store);

            $indexes = $store->maintenance()->send(new GetIndexNamesOperation(0, 10));

            $this->assertCount(2, $indexes);
            $this->assertEquals($index1->getIndexName(), $indexes[1]);
            $this->assertEquals($index2->getIndexName(), $indexes[0]);
        } finally {
            $store->close();
        }
    }

    public function testCanResetIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new Users_ByName();
            $index->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 20; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            /** @var DatabaseStatistics $stats */
            $stats = $store->maintenance()->send(new GetStatisticsOperation());
            $this->assertCount(0, $stats->getStaleIndexes());

            $store->maintenance()->send(new StopIndexingOperation());
            $store->maintenance()->send(new ResetIndexOperation($index->getIndexName()));

            /** @var DatabaseStatistics $stats */
            $stats = $store->maintenance()->send(new GetStatisticsOperation());
            $staleIndexes = $stats->getStaleIndexes();
            $this->assertCount(1, $staleIndexes);
            $this->assertEquals($index->getIndexName(), $staleIndexes[0]->getName());
        } finally {
            $store->close();
        }
    }

    private function storeUsersAndCreateTestIndex(DocumentStoreInterface $store, int $count): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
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

    private function executeQuery(
        DocumentStoreInterface $store,
        DocumentSessionInterface $session,
        string $query,
        bool $metadataOnly,
        bool $indexEntriesOnly
    ): array {
        $command = new QueryCommand($session, new IndexQuery($query), $metadataOnly, $indexEntriesOnly);
        $store->getRequestExecutor()->execute($command);

        return $command->getResult()->getResults();
    }
}
