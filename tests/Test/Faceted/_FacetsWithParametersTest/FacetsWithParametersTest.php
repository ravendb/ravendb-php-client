<?php

namespace tests\RavenDB\Test\Faceted\_FacetsWithParametersTest;

use DateInterval;
use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Facets\AggregationDocumentQueryInterface;
use RavenDB\Documents\Queries\Facets\FacetBaseArray;
use RavenDB\Documents\Queries\Facets\FacetBuilderInterface;
use RavenDB\Documents\Queries\Facets\FacetResultArray;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use RavenDB\Documents\Queries\Facets\GenericRangeFacet;
use RavenDB\Documents\Queries\Facets\RangeBuilder;
use RavenDB\Documents\Queries\Facets\RangeFacet;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Primitives\NetISO8601Utils;
use tests\RavenDB\RemoteTestBase;

class FacetsWithParametersTest extends RemoteTestBase
{
    private const string FILTERED_DATE_FACET_RQL = "from index 'FooIndex' where (dateIn != \$p0 and age < \$p1) select facet(dateIn < \$p2, dateIn >= \$p3 and dateIn < \$p4, dateIn >= \$p5)";
    private const array SAMPLE_OFFSETS = ["-4 months", "-10 months", "-13 months", "-2 years"];

    public function testFacetShouldUseParametersWithFacetBaseList(): void
    {
        $this->assertDateFacetUsesParameters(function (DocumentQueryInterface $query, DateTime $now) {
            return $query->aggregateBy([self::dateRangeFacet("dateIn", $now)]);
        });
    }

    public function testFacetShouldUseParametersWithFacetBaseArray(): void
    {
        $this->assertDateFacetUsesParameters(function (DocumentQueryInterface $query, DateTime $now) {
            return $query->aggregateBy(FacetBaseArray::fromArray([self::dateRangeFacet("dateIn", $now)]));
        });
    }

    public function testFacetShouldUseParametersWithFacetBuilder(): void
    {
        $this->assertDateFacetUsesParameters(function (DocumentQueryInterface $query, DateTime $now) {
            return $query->aggregateBy(function (FacetBuilderInterface $builder) use ($now) {
                $builder->byRanges(...self::dateRanges("dateIn", $now));
            });
        });
    }

    public function testFacetShouldUseParametersWithFacetArguments(): void
    {
        $this->assertDateFacetUsesParameters(function (DocumentQueryInterface $query, DateTime $now) {
            return $query->aggregateBy(self::dateRangeFacet("dateIn", $now));
        });
    }

    public function testFacetSetupDocumentShouldNotUseParameters(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);

            $now = new DateTime();
            $oneYearAgo = self::format(self::daysAgo($now, 365));
            $sixMonthsAgo = self::format(self::daysAgo($now, 180));

            $this->storeSampleData($store, $now);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $rangeFacet = new RangeFacet();
                $rangeFacet->setRanges([
                    "dateIn < '$oneYearAgo'",
                    "dateIn >= '$oneYearAgo' and dateIn < '$sixMonthsAgo'",
                    "dateIn >= '$sixMonthsAgo'",
                ]);

                $facetSetup = new FacetSetup();
                $facetSetup->setId("facets/FooFacets");
                $facetSetup->setRangeFacets([$rangeFacet]);

                $session->store($facetSetup);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $this->filteredQuery($session)->aggregateUsing("facets/FooFacets");

                $this->assertEquals("from index 'FooIndex' where (dateIn != \$p0 and age < \$p1) select facet(id('facets/FooFacets'))", $query->toString());

                $this->assertDateResults($query->execute(), "dateIn", $now);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $facets = $session->load(FacetSetup::class, "facets/FooFacets")->getRangeFacets();

                $query = $this->filteredQuery($session)->aggregateBy($facets->getArrayCopy());

                $this->assertEquals(
                    "from index 'FooIndex' where (dateIn != \$p0 and age < \$p1) select facet(dateIn < '$oneYearAgo', dateIn >= '$oneYearAgo' and dateIn < '$sixMonthsAgo', dateIn >= '$sixMonthsAgo')",
                    $query->toString()
                );

                $this->assertDateResults($query->execute(), "dateIn", $now);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testTwoDifferentQueriesThatAreUsingTheSameFacetWithParametersShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);

            $now = new DateTime();
            $this->storeSampleData($store, $now);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $facets = [self::dateRangeFacet("dateIn", $now)];

                $query1 = $this->filteredQuery($session)->aggregateBy($facets);

                $query2 = $session->query(Foo::class, FooIndex::class)
                    ->whereNotEquals("dateIn", null)
                    ->aggregateBy($facets);

                $this->assertEquals(self::FILTERED_DATE_FACET_RQL, $query1->toString());
                $this->assertEquals(
                    "from index 'FooIndex' where dateIn != \$p0 select facet(dateIn < \$p1, dateIn >= \$p2 and dateIn < \$p3, dateIn >= \$p4)",
                    $query2->toString()
                );

                $this->assertDateResults($query1->execute(), "dateIn", $now);
                $this->assertDateResults($query2->execute(), "dateIn", $now);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryUsingMultipleFacetsWithParametersShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);

            $now = new DateTime();
            $session = $store->openSession();
            try {
                $session->store(new Foo());
                foreach (self::SAMPLE_OFFSETS as $offset) {
                    $foo = new Foo();
                    $foo->setDateIn((clone $now)->modify($offset));
                    $foo->setDateIn2((clone $now)->modify($offset));
                    $session->store($foo);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $query = $this->filteredQuery($session)->aggregateBy([
                    self::dateRangeFacet("dateIn", $now),
                    self::dateRangeFacet("dateIn2", $now),
                ]);

                $this->assertEquals(
                    "from index 'FooIndex' where (dateIn != \$p0 and age < \$p1) select " .
                    "facet(dateIn < \$p2, dateIn >= \$p3 and dateIn < \$p4, dateIn >= \$p5), " .
                    "facet(dateIn2 < \$p6, dateIn2 >= \$p7 and dateIn2 < \$p8, dateIn2 >= \$p9)",
                    $query->toString()
                );

                $facetResult = $query->execute();

                $this->assertCount(2, $facetResult);
                $this->assertDateResults($facetResult, "dateIn", $now);
                $this->assertDateResults($facetResult, "dateIn2", $now);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testFacetShouldUseParametersWithNumbers(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);

            $session = $store->openSession();
            try {
                $session->store(self::numbers(19, 99.8, 2000, 0.25, 0.75));
                $session->store(self::numbers(17, 150, 3000, 0.75, 1.8));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $age = RangeBuilder::forPath("age");
                $long = RangeBuilder::forPath("longValue");
                $float = RangeBuilder::forPath("floatValue");
                $double = RangeBuilder::forPath("doubleValue");
                $decimal = RangeBuilder::forPath("decimalValue");

                $query = $session->query(Foo::class, FooIndex::class)
                    ->aggregateBy([
                        self::rangeFacet($age->isLessThan(18), $age->isGreaterThanOrEqualTo(18)),
                        self::rangeFacet($long->isGreaterThan(1000)->isLessThan(2500), $long->isGreaterThanOrEqualTo(2500)),
                        self::rangeFacet($float->isGreaterThan(0.65)->isLessThan(1.15), $float->isGreaterThanOrEqualTo(1.15)),
                        self::rangeFacet($double->isGreaterThan(0.15)->isLessThan(0.5), $double->isGreaterThanOrEqualTo(0.5)),
                        self::rangeFacet($decimal->isLessThan(100), $decimal->isGreaterThanOrEqualTo(100)->isLessThan(200)),
                    ]);

                $this->assertEquals(
                    "from index 'FooIndex' select facet(age < \$p0, age >= \$p1), " .
                    "facet(longValue > \$p2 and longValue < \$p3, longValue >= \$p4), " .
                    "facet(floatValue > \$p5 and floatValue < \$p6, floatValue >= \$p7), " .
                    "facet(doubleValue > \$p8 and doubleValue < \$p9, doubleValue >= \$p10), " .
                    "facet(decimalValue < \$p11, decimalValue >= \$p12 and decimalValue < \$p13)",
                    $query->toString()
                );

                $facetResult = $query->execute();

                $this->assertCount(5, $facetResult);
                foreach ($facetResult as $result) {
                    $this->assertCount(2, $result->getValues());
                    $this->assertEquals(1, $result->getValues()[0]->getCount());
                    $this->assertEquals(1, $result->getValues()[1]->getCount());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertDateFacetUsesParameters(callable $aggregate): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);

            $now = new DateTime();
            $this->storeSampleData($store, $now);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                /** @var AggregationDocumentQueryInterface $query */
                $query = $aggregate($this->filteredQuery($session), $now);

                $this->assertEquals(self::FILTERED_DATE_FACET_RQL, $query->toString());

                $this->assertDateResults($query->execute(), "dateIn", $now);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function filteredQuery(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(Foo::class, FooIndex::class)
            ->openSubclause()
            ->whereNotEquals("dateIn", null)
            ->andAlso()
            ->whereLessThan("age", 90)
            ->closeSubclause();
    }

    private function storeSampleData(DocumentStoreInterface $store, DateTime $now): void
    {
        $session = $store->openSession();
        try {
            $session->store(new Foo());
            foreach (self::SAMPLE_OFFSETS as $offset) {
                $foo = new Foo();
                $foo->setDateIn((clone $now)->modify($offset));
                $session->store($foo);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function assertDateResults(FacetResultArray $facetResult, string $key, DateTime $now): void
    {
        $this->assertArrayHasKey($key, $facetResult);
        $values = $facetResult[$key]->getValues();

        $oneYearAgo = self::format(self::daysAgo($now, 365));
        $sixMonthsAgo = self::format(self::daysAgo($now, 180));

        $this->assertEquals("$key < $oneYearAgo", $values[0]->getRange());
        $this->assertEquals(2, $values[0]->getCount());
        $this->assertEquals("$key >= $oneYearAgo and $key < $sixMonthsAgo", $values[1]->getRange());
        $this->assertEquals(1, $values[1]->getCount());
        $this->assertEquals("$key >= $sixMonthsAgo", $values[2]->getRange());
        $this->assertEquals(1, $values[2]->getCount());
    }

    private static function dateRanges(string $path, DateTime $now): array
    {
        $range = RangeBuilder::forPath($path);
        return [
            $range->isLessThan(self::daysAgo($now, 365)),
            $range->isGreaterThanOrEqualTo(self::daysAgo($now, 365))->isLessThan(self::daysAgo($now, 180)),
            $range->isGreaterThanOrEqualTo(self::daysAgo($now, 180)),
        ];
    }

    private static function dateRangeFacet(string $path, DateTime $now): GenericRangeFacet
    {
        return self::rangeFacet(...self::dateRanges($path, $now));
    }

    private static function rangeFacet(RangeBuilder ...$ranges): GenericRangeFacet
    {
        $facet = new GenericRangeFacet();
        foreach ($ranges as $range) {
            $facet->getRanges()->append($range);
        }
        return $facet;
    }

    private static function numbers(int $age, float $decimal, int $long, float $double, float $float): Foo
    {
        $foo = new Foo();
        $foo->setAge($age);
        $foo->setDecimalValue($decimal);
        $foo->setLongValue($long);
        $foo->setDoubleValue($double);
        $foo->setFloatValue($float);
        return $foo;
    }

    private static function daysAgo(DateTime $now, int $days): DateTime
    {
        return (clone $now)->sub(new DateInterval("P{$days}D"));
    }

    private static function format(DateTime $date): string
    {
        return NetISO8601Utils::format($date);
    }
}
