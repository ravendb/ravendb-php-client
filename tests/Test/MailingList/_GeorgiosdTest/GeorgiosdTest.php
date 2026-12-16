<?php

namespace tests\RavenDB\Test\MailingList\_GeorgiosdTest;

use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use tests\RavenDB\RemoteTestBase;

class GeorgiosdTest extends RemoteTestBase
{
    public function testCanGet304FromLazyFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new OrgIndex())->execute($store);

            $session = $store->openSession();
            try {
                $sector1 = new Sector(1, "sector1");
                $sector2 = new Sector(2, "sector2");

                for ($i = 0; $i < 10; $i++) {
                    $org = new Org();
                    $org->setId(strval($i + 1));
                    $org->setSectors([$i % 2 == 0 ? $sector1 : $sector2]);
                    $session->store($org);
                }

                $facetSetup = new FacetSetup();
                $facetSetup->setId("facets/TestFacet");
                $facetSetup->setFacets([new Facet("Sectors_Id")]);
                $session->store($facetSetup);
                $session->saveChanges();

                $session->query(Org::class, OrgIndex::class)
                    ->waitForNonStaleResults()
                    ->toList();

                for ($i = 0; $i < 5; $i++) {
                    $facetResults = $session->query(Org::class, OrgIndex::class)
                        ->waitForNonStaleResults()
                        ->aggregateUsing("facets/TestFacet")
                        ->executeLazy()
                        ->getValue();

                    $values = $facetResults["Sectors_Id"]->getValues();
                    $this->assertCount(2, $values);

                    $this->assertEquals("1", $values[0]->getRange());
                    $this->assertEquals("2", $values[1]->getRange());

                    $this->assertEquals(5, $values[0]->getCount());
                    $this->assertEquals(5, $values[1]->getCount());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
