<?php

namespace tests\RavenDB\Test\MailingList\_TomCabanskiTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class TomCabanskiTest extends RemoteTestBase
{
    public function testCanEscapeGetFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("test");
            $indexDefinition->setMaps(["from doc in docs.Users select new { doc.age, doc.isActive, doc.bookVendor }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                $facetSetup = new FacetSetup();
                $facetSetup->setId("facets/test");
                $facetSetup->setFacets([new Facet("age")]);
                $session->store($facetSetup);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(User::class, Query::index("test"))
                    ->whereEquals("isActive", true)
                    ->andAlso()
                    ->whereEquals("bookVendor", "stroheim & romann")
                    ->aggregateUsing("facets/test")
                    ->execute();

                $this->assertArrayHasKey("age", $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
