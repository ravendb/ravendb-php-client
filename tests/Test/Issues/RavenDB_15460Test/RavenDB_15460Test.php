<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15460Test;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\AbstractIndexCreationTaskArray;
use RavenDB\Documents\Indexes\AbstractIndexCreationTaskInterface;
use RavenDB\Documents\Indexes\IndexCreation;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Indexes\IndexStats;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_15460Test extends RemoteTestBase
{
    public function testSettingIndexPriorityShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->validatePriority($store, fn() => new Companies_Counts_ByName());
            $this->validatePriority($store, fn() => new Companies_Counts_ByName_MultiMap());
            $this->validatePriority($store, fn() => new Companies_Counts_ByName_JavaScript());
        } finally {
            $store->close();
        }
    }

    private function validatePriority(DocumentStoreInterface $store, Closure $createIndex): void
    {
        /** @var AbstractIndexCreationTaskInterface $index */
        $index = $createIndex();
        IndexCreation::createIndexes(AbstractIndexCreationTaskArray::fromArray([$index]), $store);
        $this->assertPriority($store, $index->getIndexName(), IndexPriority::high());

        $index->setPriority(IndexPriority::low());
        IndexCreation::createIndexes(AbstractIndexCreationTaskArray::fromArray([$index]), $store);
        $this->assertPriority($store, $index->getIndexName(), IndexPriority::low());

        $index->setPriority(IndexPriority::high());
        $index->execute($store);
        $this->assertPriority($store, $index->getIndexName(), IndexPriority::high());

        $index->setPriority(IndexPriority::low());
        $store->executeIndex($index);
        $this->assertPriority($store, $index->getIndexName(), IndexPriority::low());

        $index = $createIndex();
        $store->maintenance()->send(new PutIndexesOperation($index->createIndexDefinition()));
        $this->assertPriority($store, $index->getIndexName(), IndexPriority::high());
    }

    private function assertPriority(DocumentStoreInterface $store, string $indexName, IndexPriority $expected): void
    {
        /** @var IndexDefinition $indexDefinition */
        $indexDefinition = $store->maintenance()->send(new GetIndexOperation($indexName));
        /** @var IndexStats $indexStats */
        $indexStats = $store->maintenance()->send(new GetIndexStatisticsOperation($indexName));

        $this->assertEquals($expected->getValue(), $indexDefinition->getPriority()->getValue());
        $this->assertEquals($expected->getValue(), $indexStats->getPriority()->getValue());
    }
}
