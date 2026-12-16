<?php

namespace tests\RavenDB\Test\MailingList\_NberardiTest;

use tests\RavenDB\RemoteTestBase;

class NberardiTest extends RemoteTestBase
{
    public function testSpatialSearchShouldIntegrateDistanceAsABoostFactor(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new SpatialIndex());

            $session = $store->openSession();
            try {
                foreach (["se/1" => 45.70955, "se/2" => 45.50955, "se/3" => 45.60955] as $id => $latitude) {
                    $entity = new SpatialEntity();
                    $entity->setId($id);
                    $entity->setLatitude($latitude);
                    $entity->setLongitude(-73.569131);
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            foreach ([[45.50955, -73.569133], ["POINT (-73.569133 45.50955)", null]] as [$latitudeOrShapeWkt, $longitude]) {
                $session = $store->openSession();
                try {
                    $results = $session->advanced()->documentQuery(SpatialEntity::class, "SpatialIndex")
                        ->withinRadiusOf("coordinates", 500, 45.50955, -73.569133)
                        ->orderByDistance("coordinates", $latitudeOrShapeWkt, $longitude)
                        ->toList();

                    $this->assertEquals(["se/2", "se/3", "se/1"], array_map(fn(SpatialEntity $x) => $x->getId(), $results));
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }
}
