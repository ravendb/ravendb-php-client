<?php

namespace tests\RavenDB\Test\MailingList\_IdComesBackLowerCaseTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use tests\RavenDB\RemoteTestBase;

class IdComesBackLowerCaseTest extends RemoteTestBase
{
    public function testShouldReturnMatchingProductWithGivenIdWhenSelectingAllFields(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $products = $session->advanced()->documentQuery(Product::class, Product_AvailableForSale3::class)
                    ->waitForNonStaleResults()
                    ->selectFields(Product::class)
                    ->whereLucene("Any", "MyName1")
                    ->toList();

                $this->assertEquals("Products/100", $products[0]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldReturnMatchingProductWithGivenId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $products = $session->advanced()->documentQuery(Product::class, Product_AvailableForSale3::class)
                    ->waitForNonStaleResults()
                    ->whereLucene("Any", "MyName1")
                    ->toList();

                $this->assertEquals("Products/100", $products[0]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentStoreInterface $store): void
    {
        (new Product_AvailableForSale3())->execute($store);

        $product1 = new Product();
        $product1->setId("Products/100");
        $product1->setName("MyName1");
        $product1->setBrand("MyBrand1");

        $product2 = new Product();
        $product2->setId("Products/101");
        $product2->setName("MyName2");
        $product2->setBrand("MyBrand2");

        $facet = new Facet();
        $facet->setFieldName("brand");

        $facetSetup = new FacetSetup();
        $facetSetup->setId("facets/ProductFacets");
        $facetSetup->setFacets([$facet]);

        $session = $store->openSession();
        try {
            foreach ($session->query(Product::class)->waitForNonStaleResults()->toList() as $productDoc) {
                $session->delete($productDoc);
            }
            $session->saveChanges();

            $session->store($product1);
            $session->store($product2);
            $session->store($facetSetup);
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $session = $store->openSession();
        try {
            $this->assertCount(2, $session->query(Product::class)->toList());
        } finally {
            $session->close();
        }
    }
}
