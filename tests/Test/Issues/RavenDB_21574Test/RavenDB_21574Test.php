<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21574Test;

use RavenDB\Constants\ConfigurationIndexes;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\AbstractIndexCreationTaskArray;
use RavenDB\Documents\Indexes\IndexCreation;
use RavenDB\Documents\Indexes\SearchEngineType;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21574Test extends RemoteTestBase
{
    public function testSettingIndexSearchEngineTypeShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->validateSearchEngineType($store, CompanyIndex::class);
            $this->validateSearchEngineType($store, CompanyIndex_MultiMap::class);
            $this->validateSearchEngineType($store, CompanyIndex_JavaScript::class);
        } finally {
            $store->close();
        }
    }

    private function validateSearchEngineType(DocumentStoreInterface $store, string $indexClass): void
    {
        $index = new $indexClass();
        IndexCreation::createIndexes(AbstractIndexCreationTaskArray::fromArray([$index]), $store);
        $this->assertSearchEngineType($store, $index->getIndexName(), "Corax");

        $index->setSearchEngineType(SearchEngineType::lucene());
        IndexCreation::createIndexes(AbstractIndexCreationTaskArray::fromArray([$index]), $store);
        $this->assertSearchEngineType($store, $index->getIndexName(), "Lucene");

        $index->setSearchEngineType(SearchEngineType::corax());
        $index->execute($store);
        $this->assertSearchEngineType($store, $index->getIndexName(), "Corax");

        $index->setSearchEngineType(SearchEngineType::lucene());
        $store->executeIndex($index);
        $this->assertSearchEngineType($store, $index->getIndexName(), "Lucene");

        $index = new $indexClass();
        $store->maintenance()->send(new PutIndexesOperation($index->createIndexDefinition()));
        $this->assertSearchEngineType($store, $index->getIndexName(), "Corax");
    }

    private function assertSearchEngineType(DocumentStoreInterface $store, string $indexName, string $expected): void
    {
        $this->waitForIndexing($store);

        $indexDefinition = $store->maintenance()->send(new GetIndexOperation($indexName));
        $indexStats = $store->maintenance()->send(new GetIndexStatisticsOperation($indexName));

        $this->assertEquals($expected, $indexDefinition->getConfiguration()[ConfigurationIndexes::INDEXING_STATIC_SEARCH_ENGINE_TYPE]);
        $this->assertEquals($expected, $indexStats->getSearchEngineType()->getValue());
    }
}
