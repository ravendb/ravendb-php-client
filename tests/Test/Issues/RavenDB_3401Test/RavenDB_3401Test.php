<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3401Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3401Test extends RemoteTestBase
{
    public function testProjections_with_property_rename(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new Customers_ByName();
            $index->execute($store);

            $session = $store->openSession();
            try {
                $customer = new Customer();
                $customer->setName("John");
                $customer->setAddress("Tel Aviv");
                $session->store($customer);
                $session->saveChanges();

                $this->waitForIndexing($store);

                $projection = $session->query(Customer::class, $index->getIndexName())
                    ->selectFields(CustomerProjection::class, new QueryData(
                        ["name", "address", "address", "name"],
                        ["name", "otherThanName", "otherThanName2", "anotherOtherThanName"]
                    ))
                    ->single();

                $this->assertEquals("John", $projection->getName());
                $this->assertEquals("Tel Aviv", $projection->getOtherThanName());
                $this->assertEquals("Tel Aviv", $projection->getOtherThanName2());
                $this->assertEquals("John", $projection->getAnotherOtherThanName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
