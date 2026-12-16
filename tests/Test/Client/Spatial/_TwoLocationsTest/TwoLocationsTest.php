<?php

namespace tests\RavenDB\Test\Client\Spatial\_TwoLocationsTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\Spatial\SpatialRelation;
use RavenDB\Documents\Queries\Spatial\SpatialCriteriaFactory;
use tests\RavenDB\RavenTestHelper;
use tests\RavenDB\RemoteTestBase;

class TwoLocationsTest extends RemoteTestBase
{
    public function testCanQueryByMultipleLocations(): void
    {
        $this->assertBothLocationsMatch(new MultiLocations(), "location");
    }

    public function testCanQueryByMultipleLocationsWithCustomFieldName(): void
    {
        $this->assertBothLocationsMatch(new MultiLocationsCustomFieldName(), "someField");
    }

    public function testCanQueryByMultipleLocationsRaw(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new MultiLocationsCustomFieldName())->execute($store);
            self::storeEvent($store);

            $session = $store->openSession();
            try {
                $list = $session->query(Event::class, MultiLocationsCustomFieldName::class)
                    ->spatial("someField", function (SpatialCriteriaFactory $factory) {
                        return $factory->relatesToShape("Circle(34.770740 32.059029 d=1.000000)", SpatialRelation::within());
                    })
                    ->waitForNonStaleResults()
                    ->toList();

                RavenTestHelper::assertNoIndexErrors($store);
                $this->assertNotEmpty($list);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertBothLocationsMatch(MultiLocations|MultiLocationsCustomFieldName $index, string $fieldName): void
    {
        $store = $this->getDocumentStore();
        try {
            $index->execute($store);
            self::storeEvent($store);

            foreach ([[32.0590291, 34.7707401], [32.1104641, 34.8417456]] as [$latitude, $longitude]) {
                $session = $store->openSession();
                try {
                    $list = $session->query(Event::class, get_class($index))
                        ->spatial($fieldName, function (SpatialCriteriaFactory $factory) use ($latitude, $longitude) {
                            return $factory->withinRadius(1, $latitude, $longitude);
                        })
                        ->waitForNonStaleResults()
                        ->toList();

                    RavenTestHelper::assertNoIndexErrors($store);
                    $this->assertNotEmpty($list);
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    private static function storeEvent(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $event = new Event();
            $event->setName("Trial");
            $event->setLocations([self::location(32.1067536, 34.8357353), self::location(32.0624912, 34.7700725)]);
            $session->store($event);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function location(float $lat, float $lng): Location
    {
        $location = new Location();
        $location->setLat($lat);
        $location->setLng($lng);
        return $location;
    }
}
