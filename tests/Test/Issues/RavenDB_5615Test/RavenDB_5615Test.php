<?php

namespace tests\RavenDB\Test\Issues\RavenDB_5615Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Indexes\IndexStats;
use RavenDB\Documents\Operations\Indexes\DisableIndexOperation;
use RavenDB\Documents\Operations\Indexes\EnableIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\SetIndexesPriorityOperation;
use RavenDB\Documents\Operations\Indexes\StartIndexOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_5615Test extends RemoteTestBase
{
    public function testCanEnableAndDisableIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new Users_ByCity();
            $index->execute($store);
            $indexName = $index->getIndexName();

            $this->assertRunning($store, $indexName);

            $store->maintenance()->send(new EnableIndexOperation($indexName));
            $this->assertRunning($store, $indexName);

            $store->maintenance()->send(new DisableIndexOperation($indexName));
            $this->assertDisabled($store, $indexName);

            $store->maintenance()->send(new DisableIndexOperation($indexName));
            $this->assertDisabled($store, $indexName);

            $store->maintenance()->send(new StartIndexOperation($indexName));
            $this->assertDisabled($store, $indexName);

            $store->maintenance()->send(new EnableIndexOperation($indexName));
            $this->assertRunning($store, $indexName);
        } finally {
            $store->close();
        }
    }

    public function testCanChangeIndexPriority(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new Users_ByCity();
            $index->execute($store);
            $indexName = $index->getIndexName();

            $this->assertTrue($this->getIndexStats($store, $indexName)->getPriority()->isNormal());

            $store->maintenance()->send(new SetIndexesPriorityOperation($indexName, IndexPriority::normal()));
            $this->assertTrue($this->getIndexStats($store, $indexName)->getPriority()->isNormal());

            $store->maintenance()->send(new SetIndexesPriorityOperation($indexName, IndexPriority::low()));
            $this->assertTrue($this->getIndexStats($store, $indexName)->getPriority()->isLow());

            $store->maintenance()->send(new SetIndexesPriorityOperation($indexName, IndexPriority::high()));
            $this->assertTrue($this->getIndexStats($store, $indexName)->getPriority()->isHigh());
        } finally {
            $store->close();
        }
    }

    private function getIndexStats(DocumentStoreInterface $store, string $indexName): IndexStats
    {
        return $store->maintenance()->send(new GetIndexStatisticsOperation($indexName));
    }

    private function assertRunning(DocumentStoreInterface $store, string $indexName): void
    {
        $indexStats = $this->getIndexStats($store, $indexName);
        $this->assertTrue($indexStats->getState()->isNormal());
        $this->assertTrue($indexStats->getStatus()->isRunning());
    }

    private function assertDisabled(DocumentStoreInterface $store, string $indexName): void
    {
        $indexStats = $this->getIndexStats($store, $indexName);
        $this->assertTrue($indexStats->getState()->isDisabled());
        $this->assertTrue($indexStats->getStatus()->isDisabled());
    }
}
