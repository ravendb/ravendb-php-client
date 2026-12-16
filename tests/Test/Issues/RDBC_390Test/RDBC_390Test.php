<?php

namespace tests\RavenDB\Test\Issues\RDBC_390Test;

use RavenDB\Documents\Queries\Facets\Facet;
use tests\RavenDB\Infrastructure\Orders\Company;
use tests\RavenDB\RemoteTestBase;

class RDBC_390Test extends RemoteTestBase
{
    public function testFacetQueryShouldEscapeFieldNameAndDisplayFieldNameProperlyIfNeeded(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $colourFacet = new Facet();
                $colourFacet->setFieldName("Colour with space");
                $colourFacet->setDisplayFieldName("Alias with space");

                $abilityFacet = new Facet();
                $abilityFacet->setFieldName("Ability");

                $facetQuery = $session->advanced()->documentQuery(Company::class)
                    ->aggregateBy($colourFacet, $abilityFacet);

                $this->assertEquals(
                    "from 'Companies' select facet('Colour with space') as 'Alias with space', facet(Ability)",
                    $facetQuery->toString()
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
