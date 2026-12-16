<?php

namespace tests\RavenDB\Test\Corax\RavenDB_26236Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\NullsOrdering;
use RavenDB\Documents\Session\OrderingType;
use RavenDB\Exceptions\InvalidQueryException;
use RavenDB\ServerWide\DatabaseRecord;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class RavenDB_26236Test extends RemoteTestBase
{
    private string $searchEngine = "Corax";
    private ?string $nullsSortMode = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $this->markTestSkipped("Per-query nulls ordering requires RavenDB 7.2");
        }
    }

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings["Indexing.Static.SearchEngineType"] = $this->searchEngine;
        $settings["Indexing.Auto.SearchEngineType"] = $this->searchEngine;
        if ($this->nullsSortMode !== null) {
            $settings["Indexing.Querying.Corax.NullsSortMode"] = $this->nullsSortMode;
        }
        $dbRecord->setSettings($settings);
    }

    public function testCanUsePerQueryNullsClauseWhenSortingString(): void
    {
        $this->assertSingleFieldNullsOrdering("name", OrderingType::string(), fn(Document $d) => $d->getName());
    }

    public function testCanUsePerQueryNullsClauseWhenSortingInt(): void
    {
        $this->assertSingleFieldNullsOrdering("intValue", OrderingType::long(), fn(Document $d) => $d->getIntValue());
    }

    public function testCanUsePerQueryNullsClauseWhenSortingDouble(): void
    {
        $this->assertSingleFieldNullsOrdering("doubleValue", OrderingType::double(), fn(Document $d) => $d->getDoubleValue());
    }

    public function testCanUsePerQueryNullsClauseWhenSortingAlphaNumeric(): void
    {
        $this->assertSingleFieldNullsOrdering("name", OrderingType::alphaNumeric(), fn(Document $d) => $d->getName());
    }

    public function testCanUsePerQueryNullsClauseWhenSortingSpatial(): void
    {
        $store = $this->createStoreWithFixture();
        try {
            $latitude = fn(Document $d) => $d->getLocation()?->getLatitude();

            foreach (self::combinations() as [$isAutoIndex, $isAscending, $nullsFirst]) {
                $session = $store->openSession();
                try {
                    $distance = $isAutoIndex
                        ? "spatial.distance(spatial.point(location.latitude, location.longitude), spatial.point(0,0))"
                        : "spatial.distance(location, spatial.point(0,0))";
                    $rql = self::fromClause($isAutoIndex) . " where exists(id()) order by $distance " . self::direction($isAscending) . " " . self::nullsClause($nullsFirst);
                    $this->assertNullsOrdering($session->advanced()->rawQuery(Document::class, $rql)->waitForNonStaleResults()->toList(), $latitude, $isAscending, $nullsFirst);

                    $field = $isAutoIndex ? new PointField("location.latitude", "location.longitude") : "location";
                    $nulls = self::nullsOrdering($nullsFirst);
                    $query = self::documentQuery($session, $isAutoIndex);
                    $query = $isAscending
                        ? $query->orderByDistance($field, 0, 0, 0, $nulls)
                        : $query->orderByDistanceDescending($field, 0, 0, 0, $nulls);

                    $this->assertStringEndsWith(self::direction($isAscending, true) . self::nullsClause($nullsFirst), $query->toString());
                    $this->assertNullsOrdering($query->toList(), $latitude, $isAscending, $nullsFirst);
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanMixPerClauseNullsInMultiSort(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Document::create("a", null));
                $session->store(Document::create(null, 2));
                $session->store(Document::create("a", 1));
                $session->store(Document::create(null, null));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new DocumentIndex())->execute($store);
            $this->waitForIndexing($store);

            foreach ([false, true] as $isAutoIndex) {
                foreach ([true, false] as $isAscending) {
                    foreach ([true, false] as $primaryNullsFirst) {
                        foreach ([true, false] as $secondaryNullsFirst) {
                            $session = $store->openSession();
                            try {
                                $direction = self::direction($isAscending);
                                $rql = self::fromClause($isAutoIndex) . " where exists(id()) order by name $direction " . self::nullsClause($primaryNullsFirst)
                                    . ", intValue as long $direction " . self::nullsClause($secondaryNullsFirst);
                                $fromRql = $session->advanced()->rawQuery(Document::class, $rql)->waitForNonStaleResults()->toList();

                                $query = self::documentQuery($session, $isAutoIndex);
                                $query = $isAscending
                                    ? $query->orderBy("name", OrderingType::string(), self::nullsOrdering($primaryNullsFirst))
                                        ->orderBy("intValue", OrderingType::long(), self::nullsOrdering($secondaryNullsFirst))
                                    : $query->orderByDescending("name", OrderingType::string(), self::nullsOrdering($primaryNullsFirst))
                                        ->orderByDescending("intValue", OrderingType::long(), self::nullsOrdering($secondaryNullsFirst));
                                $fromDocumentQuery = $query->toList();

                                $pairs = fn(array $documents) => array_map(fn(Document $d) => [$d->getName(), $d->getIntValue()], $documents);
                                $nameValues = [null, "a"];
                                $intValues = [null, 1, 2];
                                $expected = [];
                                foreach (self::expectedOrder($nameValues, $isAscending, $primaryNullsFirst) as $name) {
                                    foreach (self::expectedOrder($intValues, $isAscending, $secondaryNullsFirst) as $int) {
                                        if (in_array([$name, $int], [["a", null], [null, 2], ["a", 1], [null, null]], true)) {
                                            $expected[] = [$name, $int];
                                        }
                                    }
                                }

                                $this->assertSame($expected, $pairs($fromRql));
                                $this->assertSame($expected, $pairs($fromDocumentQuery));
                            } finally {
                                $session->close();
                            }
                        }
                    }
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryClauseOverridesIndexConfig(): void
    {
        foreach (["NullsSmallest" => true, "NullsLargest" => false] as $mode => $configNullIsSmallest) {
            $this->nullsSortMode = $mode;
            $store = $this->createStoreWithFixture();
            try {
                $session = $store->openSession();
                try {
                    $queryNullsFirst = !$configNullIsSmallest;
                    $results = $session->query(Document::class, DocumentIndex::class)
                        ->whereExists("id")
                        ->orderBy("name", OrderingType::string(), self::nullsOrdering($queryNullsFirst))
                        ->toList();

                    $this->assertNullsOrdering($results, fn(Document $d) => $d->getName(), true, $queryNullsFirst);
                } finally {
                    $session->close();
                }
            } finally {
                $store->close();
            }
        }
    }

    public function testOrderByNullsClauseOnLuceneIndexThrows(): void
    {
        $this->searchEngine = "Lucene";
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Document::create("a", null));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            foreach ([NullsOrdering::first(), NullsOrdering::last()] as $nulls) {
                $session = $store->openSession();
                try {
                    $session->query(Document::class)->orderBy("name", OrderingType::string(), $nulls)->toList();
                    $this->fail("Expected InvalidQueryException");
                } catch (InvalidQueryException $exception) {
                    $this->assertStringContainsString("NULLS FIRST", $exception->getMessage());
                    $this->assertStringContainsString("Lucene", $exception->getMessage());
                    $this->assertStringContainsString("Corax", $exception->getMessage());
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    private function assertSingleFieldNullsOrdering(string $field, OrderingType $ordering, callable $value): void
    {
        $store = $this->createStoreWithFixture();
        try {
            foreach (self::combinations() as [$isAutoIndex, $isAscending, $nullsFirst]) {
                $session = $store->openSession();
                try {
                    $as = $ordering->isString() ? "" : " as " . $ordering->getValue();
                    $rql = self::fromClause($isAutoIndex) . " where exists(id()) order by $field$as " . self::direction($isAscending) . " " . self::nullsClause($nullsFirst);
                    $this->assertNullsOrdering($session->advanced()->rawQuery(Document::class, $rql)->waitForNonStaleResults()->toList(), $value, $isAscending, $nullsFirst);

                    $query = self::documentQuery($session, $isAutoIndex);
                    $query = $isAscending
                        ? $query->orderBy($field, $ordering, self::nullsOrdering($nullsFirst))
                        : $query->orderByDescending($field, $ordering, self::nullsOrdering($nullsFirst));

                    $this->assertStringEndsWith("order by $field$as" . self::direction($isAscending, true) . self::nullsClause($nullsFirst), $query->toString());
                    $this->assertNullsOrdering($query->toList(), $value, $isAscending, $nullsFirst);
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    private function assertNullsOrdering(array $results, callable $value, bool $isAscending, bool $nullsFirst): void
    {
        $values = array_map($value, $results);
        $this->assertSame(self::expectedOrder($values, $isAscending, $nullsFirst), $values);
    }

    private function createStoreWithFixture(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        $session = $store->openSession();
        try {
            $session->store(Document::create(null, null), "documents/null");
            $session->store(Document::create("a", 1, 1, new Geo(10, 10)));
            $session->store(Document::create("b", 2, 2, new Geo(20, 20)));
            $session->store(Document::create(null, null), "documents/missing");
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $store->operations()->sendAsync(new PatchByQueryOperation(
            "from Documents where id() == 'documents/missing' update { delete this.name; delete this.intValue; delete this.doubleValue; delete this.location; }"
        ))->waitForCompletion();

        (new DocumentIndex())->execute($store);
        $this->waitForIndexing($store);

        return $store;
    }

    private static function expectedOrder(array $values, bool $isAscending, bool $nullsFirst): array
    {
        $nulls = array_values(array_filter($values, fn($v) => $v === null));
        $nonNulls = array_values(array_filter($values, fn($v) => $v !== null));
        sort($nonNulls);
        if (!$isAscending) {
            $nonNulls = array_reverse($nonNulls);
        }
        return $nullsFirst ? array_merge($nulls, $nonNulls) : array_merge($nonNulls, $nulls);
    }

    private static function documentQuery(DocumentSessionInterface $session, bool $isAutoIndex): DocumentQueryInterface
    {
        $query = $isAutoIndex
            ? $session->advanced()->documentQuery(Document::class)
            : $session->advanced()->documentQuery(Document::class, DocumentIndex::class);

        return $query->waitForNonStaleResults()->whereExists("id");
    }

    private static function combinations(): array
    {
        $combinations = [];
        foreach ([false, true] as $isAutoIndex) {
            foreach ([true, false] as $isAscending) {
                foreach ([true, false] as $nullsFirst) {
                    $combinations[] = [$isAutoIndex, $isAscending, $nullsFirst];
                }
            }
        }
        return $combinations;
    }

    private static function fromClause(bool $isAutoIndex): string
    {
        return $isAutoIndex ? "from Documents" : "from index 'DocumentIndex'";
    }

    private static function direction(bool $isAscending, bool $asWritten = false): string
    {
        if ($asWritten) {
            return $isAscending ? " " : " desc ";
        }
        return $isAscending ? "asc" : "desc";
    }

    private static function nullsClause(bool $nullsFirst): string
    {
        return $nullsFirst ? "nulls first" : "nulls last";
    }

    private static function nullsOrdering(bool $nullsFirst): NullsOrdering
    {
        return $nullsFirst ? NullsOrdering::first() : NullsOrdering::last();
    }
}
