<?php

namespace tests\RavenDB\Test\MailingList\_Linmouhong2Test;

use tests\RavenDB\RemoteTestBase;

class Linmouhong2Test extends RemoteTestBase
{
    public function testCanQuerySuccessfully(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new ProductIndex())->execute($store);

            $session = $store->openSession();
            try {
                foreach (["Product 1", "Product 2"] as $name) {
                    $product = new Product();
                    $product->setName($name);
                    $session->store($product);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $products = $session->query(Product::class, ProductIndex::class)
                    ->waitForNonStaleResults()
                    ->orderBy("Category_Id")
                    ->toList();

                $this->assertNotEmpty($products);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
