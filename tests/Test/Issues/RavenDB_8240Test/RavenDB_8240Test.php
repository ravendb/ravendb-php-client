<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8240Test;

use tests\RavenDB\Infrastructure\Orders\Product;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8240Test extends RemoteTestBase
{
    public function testCan_group_by_constant_in_dynamic_query(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 2; $i++) {
                    $product = new Product();
                    $product->setPricePerUnit(10);
                    $session->store($product);
                }
                $session->saveChanges();

                foreach (['"Name"', "1", "True", "null"] as $constant) {
                    $results = $session->advanced()
                        ->rawQuery(ProductsStatistics::class, "from 'Products' group by $constant select sum(pricePerUnit) as totalPrice, count() as productsCount")
                        ->toList();

                    $this->assertCount(1, $results);
                    $this->assertEquals(20, $results[0]->getTotalPrice());
                    $this->assertEquals(2, $results[0]->getProductsCount());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
