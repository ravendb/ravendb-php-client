<?php

namespace tests\RavenDB\Test\Client\Indexing\IndexLockingTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexDefinitionArray;
use RavenDB\Documents\Indexes\IndexLockMode;
use RavenDB\Documents\Indexes\IndexStats;
use RavenDB\Documents\Operations\Indexes\GetIndexesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\IndexLockParameters;
use RavenDB\Documents\Operations\Indexes\SetIndexesLockOperation;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Exceptions\IllegalArgumentException;
use tests\RavenDB\Infrastructure\Entity\Person;
use tests\RavenDB\RemoteTestBase;

class IndexLockingTest extends RemoteTestBase
{
    private const AUTO_INDEX_LOCK_ERROR = "Indexes list contains Auto-Indexes. Lock Mode is not set for Auto-Indexes.";

    public function testSetLockModeForAutoIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $autoIndexName = $this->createAutoIndex($store, "Vasia");

            /** @var IndexDefinition $index */
            $index = $store->maintenance()->send(new GetIndexOperation($autoIndexName));
            $this->assertTrue($index->getLockMode()->isUnlock());

            foreach ([IndexLockMode::lockedIgnore(), IndexLockMode::lockedError()] as $mode) {
                try {
                    $store->maintenance()->send(new SetIndexesLockOperation($index->getName(), $mode));
                    $this->fail("Expected IllegalArgumentException for auto index");
                } catch (IllegalArgumentException $exception) {
                    $this->assertEquals(self::AUTO_INDEX_LOCK_ERROR, $exception->getMessage());
                }

                /** @var IndexDefinition $index */
                $index = $store->maintenance()->send(new GetIndexOperation($autoIndexName));
                $this->assertTrue($index->getLockMode()->isUnlock());
            }
        } finally {
            $store->close();
        }
    }

    public function testSetLockModeForStaticIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new IndexSample())->execute($store);

            /** @var IndexDefinitionArray $indexes */
            $indexes = $store->maintenance()->send(new GetIndexesOperation(0, 128));
            $this->assertCount(1, $indexes);

            $indexName = $indexes[0]->getName();

            $this->assertTrue($this->getIndexStats($store, $indexName)->getLockMode()->isUnlock());

            $store->maintenance()->send(new SetIndexesLockOperation($indexName, IndexLockMode::lockedIgnore()));
            $this->assertTrue($this->getIndexStats($store, $indexName)->getLockMode()->isLockedIgnore());

            $store->maintenance()->send(new SetIndexesLockOperation($indexName, IndexLockMode::lockedError()));
            $this->assertTrue($this->getIndexStats($store, $indexName)->getLockMode()->isLockedError());
        } finally {
            $store->close();
        }
    }

    public function testSetLockModeForStaticAndAutoIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $autoIndexName = $this->createAutoIndex($store, "Danielle");

            $staticIndex = new IndexSample();
            $staticIndex->execute($store);
            $staticIndexName = $staticIndex->getIndexName();

            $this->assertIndexesUnlocked($store, $autoIndexName, $staticIndexName);

            $parameters = new IndexLockParameters();
            $parameters->setMode(IndexLockMode::lockedIgnore());
            $parameters->setIndexNames([$autoIndexName, $staticIndexName]);

            try {
                $store->maintenance()->send(new SetIndexesLockOperation($parameters));
                $this->fail("Expected IllegalArgumentException for auto index");
            } catch (IllegalArgumentException $exception) {
                $this->assertEquals(self::AUTO_INDEX_LOCK_ERROR, $exception->getMessage());
            }

            $this->assertIndexesUnlocked($store, $autoIndexName, $staticIndexName);
        } finally {
            $store->close();
        }
    }

    private function createAutoIndex(DocumentStoreInterface $store, string $name): string
    {
        $session = $store->openSession();
        try {
            $person = new Person();
            $person->setName($name);
            $session->store($person);
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $session = $store->openSession();
        try {
            $statistics = new QueryStatistics();
            $session->query(Person::class)
                ->waitForNonStaleResults()
                ->statistics($statistics)
                ->whereEquals("name", $name)
                ->toList();

            return $statistics->getIndexName();
        } finally {
            $session->close();
        }
    }

    private function assertIndexesUnlocked(DocumentStoreInterface $store, string ...$indexNames): void
    {
        /** @var IndexDefinitionArray $indexes */
        $indexes = $store->maintenance()->send(new GetIndexesOperation(0, 128));
        $this->assertCount(count($indexNames), $indexes);

        /** @var IndexDefinition $index */
        foreach ($indexes as $index) {
            $this->assertContains($index->getName(), $indexNames);
            $this->assertTrue($index->getLockMode()->isUnlock());
        }
    }

    private function getIndexStats(DocumentStoreInterface $store, string $indexName): IndexStats
    {
        return $store->maintenance()->send(new GetIndexStatisticsOperation($indexName));
    }
}
