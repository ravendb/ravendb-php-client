<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\NullsOrdering;
use RavenDB\ServerWide\DatabaseRecord;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class SpatialSortingMultipleFieldsTest extends RemoteTestBase
{
    private const LUCENE = "Lucene";
    private const CORAX = "Corax";

    private string $searchEngine = self::LUCENE;

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $this->markTestSkipped("Sorting by the nearest point of a spatial field requires RavenDB 7.2");
        }
    }

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings["Indexing.Static.SearchEngineType"] = $this->searchEngine;
        $settings["Indexing.Auto.SearchEngineType"] = $this->searchEngine;
        $dbRecord->setSettings($settings);
    }

    public function testOrderByDistanceUsesTheRequestedSpatialField(): void
    {
        $this->forEachEngine([self::LUCENE, self::CORAX], function (DocumentStoreInterface $store) {
            (new People_ByHomeAndWork())->execute($store);
            $this->storePeople($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $byHome = $session->query(Person::class, People_ByHomeAndWork::class)->orderByDistance("home", 10, 10)->toList();
                $this->assertEquals(["A", "B"], self::names($byHome));

                $byWork = $session->query(Person::class, People_ByHomeAndWork::class)->orderByDistance("work", 10, 10)->toList();
                $this->assertEquals(["B", "A"], self::names($byWork));
            } finally {
                $session->close();
            }
        });
    }

    public function testOrderByDistanceUsesTheNearestPointOfTheField(): void
    {
        $this->forEachEngine([self::LUCENE, self::CORAX], function (DocumentStoreInterface $store) {
            (new Shops_ByBranches())->execute($store);
            $this->storeShops($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $ascending = $session->query(Shop::class, Shops_ByBranches::class)->orderByDistance("branches", 10, 10)->toList();
                $this->assertEquals($this->expectedAscendingShops("X", "Y"), self::names($ascending));

                $descending = $session->query(Shop::class, Shops_ByBranches::class)->orderByDistanceDescending("branches", 10, 10)->toList();
                $this->assertEquals(["Y", "X", "Z"], self::names($descending));
            } finally {
                $session->close();
            }
        });
    }

    public function testJavaScriptIndexOrdersByDistanceUsingTheNearestPointOfTheField(): void
    {
        $this->forEachEngine([self::LUCENE, self::CORAX], function (DocumentStoreInterface $store) {
            $index = new Shops_ByBranches_JavaScript();
            $index->execute($store);
            $this->storeShops($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $ascending = $session->advanced()->documentQuery(Shop::class, $index->getIndexName())->orderByDistance("branches", 10, 10)->toList();
                $this->assertEquals($this->expectedAscendingShops("X", "Y"), self::names($ascending));

                $descending = $session->advanced()->documentQuery(Shop::class, $index->getIndexName())->orderByDistanceDescending("branches", 10, 10)->toList();
                $this->assertEquals(["Y", "X", "Z"], self::names($descending));
            } finally {
                $session->close();
            }
        });
    }

    public function testAutoIndexOrdersByDistanceUsingTheRequestedSpatialField(): void
    {
        $this->forEachEngine([self::LUCENE, self::CORAX], function (DocumentStoreInterface $store) {
            $this->storePeople($store);

            $session = $store->openSession();
            try {
                $home = new PointField("homeLat", "homeLng");
                $work = new PointField("workLat", "workLng");

                $session->query(Person::class)->waitForNonStaleResults()->orderByDistance($home, 10, 10)->toList();
                $byWork = $session->query(Person::class)->waitForNonStaleResults()->orderByDistance($work, 10, 10)->toList();
                $byHome = $session->query(Person::class)->waitForNonStaleResults()->orderByDistance($home, 10, 10)->toList();

                $this->assertEquals(["A", "B"], self::names($byHome));
                $this->assertEquals(["B", "A"], self::names($byWork));
            } finally {
                $session->close();
            }
        });
    }

    public function testOrderByDistanceUsesTheCenterOfTheNearestShape(): void
    {
        $this->forEachEngine([self::LUCENE], function (DocumentStoreInterface $store) {
            (new Places_ByAreas())->execute($store);
            $this->storePlaces($store, [
                "X" => ["POLYGON ((39.5 4.5, 40.5 4.5, 40.5 5.5, 39.5 5.5, 39.5 4.5))", "POLYGON ((10 10, 11 10, 11 11, 10 11, 10 10))"],
                "Y" => ["POLYGON ((11.5 11.5, 12.5 11.5, 12.5 12.5, 11.5 12.5, 11.5 11.5))"],
            ]);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $ascending = $session->query(Place::class, Places_ByAreas::class)->orderByDistance("areas", 10, 10)->toList();
                $this->assertEquals(["X", "Y"], self::names($ascending));

                $descending = $session->query(Place::class, Places_ByAreas::class)->orderByDistanceDescending("areas", 10, 10)->toList();
                $this->assertEquals(["Y", "X"], self::names($descending));
            } finally {
                $session->close();
            }
        });
    }

    public function testOrderByDistanceOnCartesianFieldUsesTheNearestPoint(): void
    {
        $this->forEachEngine([self::LUCENE], function (DocumentStoreInterface $store) {
            (new Places_ByCartesianAreas())->execute($store);
            $this->storePlaces($store, ["X" => ["POINT (1900 1900)", "POINT (110 110)"], "Y" => ["POINT (150 150)"]]);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $ascending = $session->query(Place::class, Places_ByCartesianAreas::class)->orderByDistance("areas", "POINT (100 100)")->toList();
                $this->assertEquals(["X", "Y"], self::names($ascending));

                $descending = $session->query(Place::class, Places_ByCartesianAreas::class)->orderByDistanceDescending("areas", "POINT (100 100)")->toList();
                $this->assertEquals(["Y", "X"], self::names($descending));
            } finally {
                $session->close();
            }
        });
    }

    public function testOrderingOfEntriesWithoutASpatialValue(): void
    {
        $this->forEachEngine([self::LUCENE, self::CORAX], function (DocumentStoreInterface $store) {
            $isCorax = $this->searchEngine === self::CORAX;

            (new Spots_ByCategoryAndLocation())->execute($store);

            $session = $store->openSession();
            try {
                foreach ([["A", "g1", 10.5, 10.5], ["B", "g1", 12, 12], ["C", "g1", null, null], ["D", "g2", 11, 11], ["E", "g2", null, null]] as [$name, $category, $lat, $lng]) {
                    $spot = new Spot();
                    $spot->setName($name);
                    $spot->setCategory($category);
                    $spot->setLat($lat);
                    $spot->setLng($lng);
                    $session->store($spot);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $ascending = self::names($session->query(Spot::class, Spots_ByCategoryAndLocation::class)->orderByDistance("location", 10, 10)->toList());
                [$withValue, $withoutValue] = $isCorax ? [array_slice($ascending, 2), array_slice($ascending, 0, 2)] : [array_slice($ascending, 0, 3), array_slice($ascending, 3)];
                $this->assertEquals(["A", "D", "B"], $withValue);
                $this->assertEquals(["C", "E"], self::sorted($withoutValue));

                $descending = self::names($session->query(Spot::class, Spots_ByCategoryAndLocation::class)->orderByDistanceDescending("location", 10, 10)->toList());
                $this->assertEquals(["B", "D", "A"], array_slice($descending, 0, 3));
                $this->assertEquals(["C", "E"], self::sorted(array_slice($descending, 3)));

                $byCategoryThenDistance = $session->advanced()->documentQuery(Spot::class, Spots_ByCategoryAndLocation::class)
                    ->orderBy("category")
                    ->orderByDistance("location", 10, 10)
                    ->toList();
                $this->assertEquals($isCorax ? ["C", "A", "B", "E", "D"] : ["A", "B", "C", "D", "E"], self::names($byCategoryThenDistance));

                $byCategoryThenDistanceDescending = $session->advanced()->documentQuery(Spot::class, Spots_ByCategoryAndLocation::class)
                    ->orderBy("category")
                    ->orderByDistanceDescending("location", 10, 10)
                    ->toList();
                $this->assertEquals(["B", "A", "C", "D", "E"], self::names($byCategoryThenDistanceDescending));
            } finally {
                $session->close();
            }
        });
    }

    public function testNullsOrderingWhenSortingByTheNearestPointOfTheField(): void
    {
        $this->forEachEngine([self::CORAX], function (DocumentStoreInterface $store) {
            (new Shops_ByBranches())->execute($store);

            $session = $store->openSession();
            try {
                $outlets = [
                    ["X", "c1", [self::location(5, 40), self::location(10.5, 10.5)]],
                    ["Y", "c1", [self::location(12, 12)]],
                    ["Z", "c1", []],
                    ["W", "c2", [self::location(11, 11)]],
                    ["V", "c2", []],
                ];
                foreach ($outlets as [$name, $chain, $branches]) {
                    $session->store(self::shop($name, $branches, $chain));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            foreach ([[true, true], [true, false], [false, true], [false, false]] as [$ascending, $nullsFirst]) {
                $nulls = $nullsFirst ? NullsOrdering::first() : NullsOrdering::last();
                $orderByDistance = fn(DocumentQueryInterface $query) => $ascending
                    ? $query->orderByDistance("branches", 10, 10, nulls: $nulls)
                    : $query->orderByDistanceDescending("branches", 10, 10, nulls: $nulls);
                $place = fn(array $withValue, string $withoutValue) => $nullsFirst
                    ? [$withoutValue, ...$withValue]
                    : [...$withValue, $withoutValue];

                $session = $store->openSession();
                try {
                    $byDistance = self::names($orderByDistance($session->advanced()->documentQuery(Shop::class, Shops_ByBranches::class))->toList());

                    [$actualWithValue, $actualWithoutValue] = $nullsFirst ? [array_slice($byDistance, 2), array_slice($byDistance, 0, 2)] : [array_slice($byDistance, 0, 3), array_slice($byDistance, 3)];
                    $this->assertEquals($ascending ? ["X", "W", "Y"] : ["Y", "W", "X"], $actualWithValue);
                    $this->assertEquals(["V", "Z"], self::sorted($actualWithoutValue));

                    $byChainThenDistance = self::names($orderByDistance($session->advanced()->documentQuery(Shop::class, Shops_ByBranches::class)->orderBy("chain"))->toList());

                    $c1 = $place($ascending ? ["X", "Y"] : ["Y", "X"], "Z");
                    $c2 = $place(["W"], "V");
                    $this->assertEquals([...$c1, ...$c2], $byChainThenDistance);
                } finally {
                    $session->close();
                }
            }
        });
    }

    private function forEachEngine(array $engines, Closure $test): void
    {
        foreach ($engines as $engine) {
            $this->searchEngine = $engine;
            $store = $this->getDocumentStore();
            try {
                $test($store);
            } finally {
                $store->close();
            }
        }
    }

    private function expectedAscendingShops(string ...$shopsWithBranches): array
    {
        return $this->searchEngine === self::CORAX ? ["Z", ...$shopsWithBranches] : [...$shopsWithBranches, "Z"];
    }

    private function storePeople(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach ([["A", 10, 10, 40, 40], ["B", 20, 20, 11, 11]] as [$name, $homeLat, $homeLng, $workLat, $workLng]) {
                $person = new Person();
                $person->setName($name);
                $person->setHomeLat($homeLat);
                $person->setHomeLng($homeLng);
                $person->setWorkLat($workLat);
                $person->setWorkLng($workLng);
                $session->store($person);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function storeShops(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $session->store(self::shop("X", [self::location(5, 40), self::location(10.5, 10.5)]));
            $session->store(self::shop("Y", [self::location(12, 12)]));
            $session->store(self::shop("Z", []));
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function storePlaces(DocumentStoreInterface $store, array $areasByName): void
    {
        $session = $store->openSession();
        try {
            foreach ($areasByName as $name => $areas) {
                $place = new Place();
                $place->setName($name);
                $place->setAreas($areas);
                $session->store($place);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function shop(string $name, array $branches, ?string $chain = null): Shop
    {
        $shop = new Shop();
        $shop->setName($name);
        $shop->setChain($chain);
        $shop->setBranches($branches);
        return $shop;
    }

    private static function location(float $lat, float $lng): array
    {
        return ["lat" => $lat, "lng" => $lng];
    }

    private static function names(array $entities): array
    {
        return array_map(fn($x) => $x->getName(), $entities);
    }

    private static function sorted(array $values): array
    {
        sort($values);
        return $values;
    }
}
