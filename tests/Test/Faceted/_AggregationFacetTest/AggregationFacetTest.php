<?php

namespace tests\RavenDB\Test\Faceted\_AggregationFacetTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Facets\FacetBuilderInterface;
use RavenDB\Documents\Queries\Facets\FacetResult;
use RavenDB\Documents\Queries\Facets\FacetValue;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class AggregationFacetTest extends RemoteTestBase
{
    public function testCanHandleCountFacet(): void
    {
        $makes = $this->aggregateMakesOf2011(function (FacetBuilderInterface $f) {
            $f->byField("make");
        });

        $this->assertCount(3, $makes->getValues());
        $this->assertEquals(2, $this->valueFor($makes, "toyota")->getCount());
        $this->assertEquals(2, $this->valueFor($makes, "ford")->getCount());
        $this->assertEquals(1, $this->valueFor($makes, "hyundai")->getCount());
    }

    public function testCanHandleMaxFacet(): void
    {
        $makes = $this->aggregateMakesOf2011(function (FacetBuilderInterface $f) {
            $f->byField("make")->maxOn("price");
        });

        $this->assertCount(3, $makes->getValues());
        $this->assertEquals(1400.3, $this->valueFor($makes, "toyota")->getMax());
        $this->assertEquals(4900.3, $this->valueFor($makes, "ford")->getMax());
        $this->assertEquals(1000.3, $this->valueFor($makes, "hyundai")->getMax());
    }

    public function testCanHandleMinFacet(): void
    {
        $makes = $this->aggregateMakesOf2011(function (FacetBuilderInterface $f) {
            $f->byField("make")->minOn("price");
        });

        $this->assertCount(3, $makes->getValues());
        $this->assertEquals(1000.3, $this->valueFor($makes, "toyota")->getMin());
        $this->assertEquals(900.3, $this->valueFor($makes, "ford")->getMin());
        $this->assertEquals(1000.3, $this->valueFor($makes, "hyundai")->getMin());
    }

    public function testCanHandleSumFacet(): void
    {
        $makes = $this->aggregateMakesOf2011(function (FacetBuilderInterface $f) {
            $f->byField("make")->sumOn("price");
        });

        $this->assertCount(3, $makes->getValues());
        $this->assertEqualsWithDelta(2400.6, $this->valueFor($makes, "toyota")->getSum(), 0.0001);
        $this->assertEqualsWithDelta(5800.6, $this->valueFor($makes, "ford")->getSum(), 0.0001);
        $this->assertEqualsWithDelta(1000.3, $this->valueFor($makes, "hyundai")->getSum(), 0.0001);
    }

    public function testCanHandleAverageFacet(): void
    {
        $makes = $this->aggregateMakesOf2011(function (FacetBuilderInterface $f) {
            $f->byField("make")->averageOn("price");
        });

        $this->assertCount(3, $makes->getValues());
        $this->assertEqualsWithDelta(2400.6 / 2, $this->valueFor($makes, "toyota")->getAverage(), 0.0001);
        $this->assertEqualsWithDelta(5800.6 / 2, $this->valueFor($makes, "ford")->getAverage(), 0.0001);
        $this->assertEqualsWithDelta(1000.3, $this->valueFor($makes, "hyundai")->getAverage(), 0.0001);
    }

    public function testCanGetAggregationQueryString(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Car::class, Query::index("Cars"))
                    ->aggregateBy(function (FacetBuilderInterface $f) {
                        $f->byField("make")->sumOn("price");
                    })
                    ->toString();

                $this->assertEquals("from index 'Cars' select facet(make, sum(price))", $query);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function aggregateMakesOf2011(callable $builder): FacetResult
    {
        $store = $this->getDocumentStore();
        try {
            $this->createAggregationSampleData($store);

            $session = $store->openSession();
            try {
                $results = $session->query(Car::class, Cars::class)
                    ->whereEquals("year", 2011)
                    ->aggregateBy($builder)
                    ->execute();

                return $results["make"];
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function valueFor(FacetResult $result, string $range): FacetValue
    {
        foreach ($result->getValues() as $value) {
            if ($value->getRange() == $range) {
                return $value;
            }
        }

        $this->fail("No facet value for range " . $range);
    }

    private function createAggregationSampleData(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $session->store(Car::create("Toyota", 2011, 1000.3));
            $session->store(Car::create("Toyota", 2011, 1400.3));
            $session->store(Car::create("Toyota", 2012, 2000.3));
            $session->store(Car::create("Ford", 2011, 900.3));
            $session->store(Car::create("Ford", 2011, 4900.3));
            $session->store(Car::create("Hyundai", 2011, 1000.3));
            $session->saveChanges();
        } finally {
            $session->close();
        }

        (new Cars())->execute($store);
        $this->waitForIndexing($store);
    }
}
