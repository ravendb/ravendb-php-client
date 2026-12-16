<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9481Test;

use DateTime;
use RavenDB\Documents\Queries\Facets\FacetBuilderInterface;
use RavenDB\Documents\Queries\Facets\RangeBuilder;
use tests\RavenDB\RemoteTestBase;

class RavenDB_9481Test extends RemoteTestBase
{
    public function testAggregateQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DocsIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 1; $i <= 10; $i++) {
                    $doc = new Doc();
                    $doc->setId("doc/" . $i);
                    $doc->setIntVal($i);
                    $doc->setDateVal(self::day($i));
                    $doc->setDateValNullable(self::day($i));
                    $session->store($doc);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $int = RangeBuilder::forPath("intVal");
                $results = $session->query(Doc::class, DocsIndex::class)
                    ->aggregateBy(function (FacetBuilderInterface $builder) use ($int) {
                        $builder->byRanges(
                            $int->isLessThan(2),
                            $int->isGreaterThanOrEqualTo(2)->isLessThan(5),
                            $int->isGreaterThanOrEqualTo(5)
                        );
                    })
                    ->execute();
                $this->assertCount(3, $results["intVal"]->getValues());

                foreach (["dateVal", "dateValNullable"] as $field) {
                    $date = RangeBuilder::forPath($field);
                    $results = $session->query(Doc::class, DocsIndex::class)
                        ->aggregateBy(function (FacetBuilderInterface $builder) use ($date) {
                            $builder->byRanges(
                                $date->isLessThan(self::day(2)),
                                $date->isGreaterThanOrEqualTo(self::day(2))->isLessThan(self::day(5)),
                                $date->isGreaterThanOrEqualTo(self::day(5))
                            );
                        })
                        ->execute();
                    $this->assertCount(3, $results[$field]->getValues());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function day(int $day): DateTime
    {
        return new DateTime(sprintf("2017-01-%02d", $day));
    }
}
