<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3314Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Operations\DatabaseStatistics;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Operations\IndexInformation;
use RavenDB\Documents\Operations\Indexes\SetIndexesPriorityOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3314Test extends RemoteTestBase
{
    public function testSetIndexPriority(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleIndex())->execute($store);

            $store->maintenance()->send(new SetIndexesPriorityOperation("SampleIndex", IndexPriority::normal()));
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex")->isNormal());

            $store->maintenance()->send(new SetIndexesPriorityOperation("SampleIndex", IndexPriority::low()));
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex")->isLow());

            $store->maintenance()->send(new SetIndexesPriorityOperation("SampleIndex", IndexPriority::high()));
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex")->isHigh());
        } finally {
            $store->close();
        }
    }

    public function testSetIndexPriorityThroughIndexDefinition(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleIndex1())->execute($store);
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex1")->isHigh());

            (new SampleIndex2())->execute($store);
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex2")->isLow());

            (new SampleIndex3())->execute($store);
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex3")->isLow());

            (new SampleIndex4())->execute($store);
            $this->assertTrue($this->getIndexPriority($store, "SampleIndex4")->isNormal());
        } finally {
            $store->close();
        }
    }

    private function getIndexPriority(DocumentStoreInterface $store, string $indexName): IndexPriority
    {
        /** @var DatabaseStatistics $stats */
        $stats = $store->maintenance()->send(new GetStatisticsOperation());

        /** @var IndexInformation $index */
        foreach ($stats->getIndexes() as $index) {
            if ($index->getName() == $indexName) {
                return $index->getPriority();
            }
        }

        $this->fail("Index $indexName not found in database statistics");
    }
}
