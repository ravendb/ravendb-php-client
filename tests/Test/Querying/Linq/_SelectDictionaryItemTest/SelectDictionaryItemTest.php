<?php

namespace tests\RavenDB\Test\Querying\Linq\_SelectDictionaryItemTest;

use tests\RavenDB\RemoteTestBase;

class SelectDictionaryItemTest extends RemoteTestBase
{
    public function testSupportProjectionOnDictionaryField(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $product = new Product();
                $product->setProperties(['Vendor' => 'Hibernating Rhinos']);
                $session->store($product);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vendor = $session->query(Product::class)
                    ->waitForNonStaleResults()
                    ->selectFields(null, 'properties.Vendor')
                    ->firstOrDefault();

                $this->assertEquals('Hibernating Rhinos', $vendor);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
