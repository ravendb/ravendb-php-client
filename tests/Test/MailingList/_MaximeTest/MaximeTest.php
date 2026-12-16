<?php

namespace tests\RavenDB\Test\MailingList\_MaximeTest;

use tests\RavenDB\RemoteTestBase;

class MaximeTest extends RemoteTestBase
{
    public function testCanJustSetToSortByRelevanceWithoutFiltering(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new PlacesByTermsAndLocation())->execute($store);

            $session = $store->openSession();
            try {
                $description = "L'Université du Québec à Montréal (UQAM) est une université francophone, publique et urbaine de Montréal, dans la province du Québec au Canada.";
                foreach (["places/1" => "Université du Québec à Montréal", "places/2" => "UQAM"] as $id => $name) {
                    $place = new Place();
                    $place->setId($id);
                    $place->setName($name);
                    $place->setDescription($description);
                    $place->setLatitude(45.50955);
                    $place->setLongitude(-73.569131);
                    $session->store($place);
                }
                $session->saveChanges();

                $terms = "Université Québec Montréal";
                $places = $session->advanced()->documentQuery(Place::class, PlacesByTermsAndLocation::class)
                    ->waitForNonStaleResults()
                    ->orderByDistance("coordinates", 45.54545, -73.63908)
                    ->openSubclause()
                    ->search("name", $terms)
                    ->search("terms", $terms)
                    ->closeSubclause()
                    ->take(10)
                    ->toList();

                $this->assertEquals("places/1", $places[0]->getId());
                $this->assertEquals("places/2", $places[1]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
