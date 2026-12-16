<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10538Test;

use DateInterval;
use DateTime;
use RavenDB\Documents\Queries\Facets\FacetBuilderInterface;
use RavenDB\Documents\Queries\Facets\GenericRangeFacet;
use RavenDB\Documents\Queries\Facets\RangeBuilder;
use RavenDB\Primitives\NetISO8601Utils;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10538Test extends RemoteTestBase
{
    public function testFacetWithNullableDateTime(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new FooIndex())->execute($store);
            $now = new DateTime();

            $session = $store->openSession();
            try {
                $session->store(new Foo());
                foreach (["-4 months", "-10 months", "-13 months", "-2 years"] as $offset) {
                    $foo = new Foo();
                    $foo->setDateIn((clone $now)->modify($offset));
                    $session->store($foo);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $oneYearAgo = (clone $now)->sub(new DateInterval("P365D"));

                $facet = new GenericRangeFacet();
                $facet->getRanges()->append(RangeBuilder::forPath("dateIn")->isLessThan($oneYearAgo));

                $query = $session->query(Foo::class, FooIndex::class)
                    ->aggregateBy([$facet]);

                $this->assertEquals("from index 'FooIndex' select facet(dateIn < \$p0)", $query->toString());

                $facetResult = $query->execute();

                $this->assertArrayHasKey("dateIn", $facetResult);
                $value = $facetResult["dateIn"];
                $this->assertEquals("dateIn < " . NetISO8601Utils::format($oneYearAgo), $value->getValues()[0]->getRange());
                $this->assertEquals(2, $value->getValues()[0]->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testGeneratedFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DocsIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 1; $i <= 10; $i++) {
                    $doc = new Doc();
                    $doc->setId("doc-" . $i);
                    $doc->setDateVal(new DateTime(sprintf("2018-01-%02d", $i)));
                    $session->store($doc);
                }
                $session->saveChanges();

                $this->waitForIndexing($store);

                $range = RangeBuilder::forPath("dateVal");
                $results = $session->query(Doc::class, DocsIndex::class)
                    ->aggregateBy(function (FacetBuilderInterface $builder) use ($range) {
                        $builder->byRanges(
                            $range->isLessThan(new DateTime("2018-01-01")),
                            $range->isGreaterThanOrEqualTo(new DateTime("2018-01-01"))->isLessThan(new DateTime("2018-01-02")),
                            $range->isGreaterThanOrEqualTo(new DateTime("2018-01-02"))->isLessThan(new DateTime("2018-01-03")),
                            $range->isGreaterThanOrEqualTo(new DateTime("2018-01-03"))->isLessThan(new DateTime("2018-01-04")),
                            $range->isGreaterThanOrEqualTo(new DateTime("2018-01-04"))->isLessThan(new DateTime("2018-01-05")),
                            $range->isGreaterThanOrEqualTo(new DateTime("2018-01-05"))
                        );
                    })
                    ->execute();

                $this->assertEquals([0, 1, 1, 1, 1, 6], self::counts($results["dateVal"]->getValues()));

                $bounds = array_map(fn(int $day) => new DateTime(sprintf("2018-01-%02d", $day)), range(1, 5));

                $ranges = [$range->isLessThan($bounds[0])];
                for ($i = 0; $i < count($bounds) - 1; $i++) {
                    $ranges[] = $range->isGreaterThanOrEqualTo($bounds[$i])->isLessThan($bounds[$i + 1]);
                }
                $ranges[] = $range->isGreaterThanOrEqualTo($bounds[count($bounds) - 1]);

                $generatedResults = $session->query(Doc::class, DocsIndex::class)
                    ->aggregateBy(function (FacetBuilderInterface $builder) use ($ranges) {
                        $builder->byRanges(...$ranges);
                    })
                    ->execute();

                $this->assertEquals([0, 1, 1, 1, 1, 6], self::counts($generatedResults["dateVal"]->getValues()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function counts(iterable $values): array
    {
        $counts = [];
        foreach ($values as $value) {
            $counts[] = $value->getCount();
        }
        return $counts;
    }
}
