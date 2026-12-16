<?php

namespace tests\RavenDB\Test\Querying\Facets\_FromUserTest;

use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class FromUserTest extends RemoteTestBase
{
    public function testShouldFacetsWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleData_Index())->execute($store);

            $names = ["Raven", "MSSQL", "NoSQL", "MYSQL", "BlaaBlaa"];

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 600; $i++) {
                    $sampleData = new SampleData();
                    $sampleData->setName($names[$i % 5]);
                    $sampleData->setTag($i % 3);
                    $session->store($sampleData);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $this->expectException(IllegalStateException::class);
                $this->expectExceptionMessage("Aggregation query can select only facets while it got DistinctToken token");

                $session->advanced()->documentQuery(SampleData::class, SampleData_Index::class)
                    ->distinct()
                    ->selectFields(SampleDataResult::class, "name")
                    ->aggregateBy(fn($x) => $x->byField("tag"))
                    ->andAggregateBy(fn($x) => $x->byField("totalCount"))
                    ->execute();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
