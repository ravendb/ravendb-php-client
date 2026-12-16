<?php

namespace tests\RavenDB\Test\Faceted\_LazyFacetsTest;

use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use RavenDB\Documents\Queries\QueryOperator;
use tests\RavenDB\RemoteTestBase;

class LazyFacetsTest extends RemoteTestBase
{
    public function testDefaultOperatorIsHonouredByLazyFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            $facet = new Facet();
            $facet->setFieldName("facet1");

            $facetSetup = new FacetSetup();
            $facetSetup->setId("Facets");
            $facetSetup->setFacets([$facet]);

            $session = $store->openSession();
            try {
                $session->store($facetSetup);
                $session->store(Foo::create("term1"));
                $session->store(Foo::create("term2"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new Foos())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $facetResults = $session->advanced()->documentQuery(Foo::class, Foos::class)
                    ->usingDefaultOperator(QueryOperator::and())
                    ->whereEquals("facet1", "term1")
                    ->whereEquals("facet1", "term2")
                    ->aggregateUsing("Facets")
                    ->execute();

                $this->assertCount(0, $facetResults["facet1"]->getValues());

                $facetResults = $session->advanced()->documentQuery(Foo::class, Foos::class)
                    ->usingDefaultOperator(QueryOperator::and())
                    ->whereEquals("facet1", "term1")
                    ->whereEquals("facet1", "term2")
                    ->aggregateUsing("Facets")
                    ->executeLazy()
                    ->getValue();

                $this->assertCount(0, $facetResults["facet1"]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
