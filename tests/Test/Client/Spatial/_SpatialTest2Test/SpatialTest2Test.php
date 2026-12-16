<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialTest2Test;

use tests\RavenDB\RemoteTestBase;

class SpatialTest2Test extends RemoteTestBase
{
    public function testWeirdSpatialResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new Entity();
                $entity->setLatitude(45.829507799999988);
                $entity->setLongitude(-73.800524699999983);
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new EntitiesByLocation())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                foreach ([150000, 15000, 1500] as $meters) {
                    $results = $session->advanced()->documentQuery(Entity::class, EntitiesByLocation::class)
                        ->withinRadiusOf("coordinates", $meters * 0.000621, 45.831909, -73.810322)
                        ->orderByDistance("coordinates", 45.831909, -73.810322)
                        ->toList();

                    $this->assertCount(1, $results);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
