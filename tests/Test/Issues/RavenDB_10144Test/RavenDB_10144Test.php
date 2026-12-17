<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10144Test;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\QueryData;
use RavenDB\Type\StringSet;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10144Test extends RemoteTestBase
{
    public function testDocumentQuerySelectFields(): void
    {
        $store = $this->getDocumentStore();
        try {
            $definition = new IndexDefinition();
            $definition->setName("OrderByCompanyCountryIndex");
            $definition->setMaps(StringSet::fromArray(["from doc in docs.Orders select new { doc.company, shipTo_country = doc.shipTo.country }"]));
            $store->maintenance()->send(new PutIndexesOperation($definition));

            $session = $store->openSession();
            try {
                $session->store(self::order("Sweden", "Stockholm"));
                $session->store(self::order("Germany", "Berlin"));

                $company = new Company();
                $company->setName("HR");
                $session->store($company, "companies/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $docQuery = $session->advanced()
                    ->documentQuery(Order::class, "OrderByCompanyCountryIndex")
                    ->whereEquals("shipTo_country", "Sweden")
                    ->selectFields(OrderResult::class, QueryData::customFunction("o", "{ order : o, company : load(o.company) }"));

                $this->assertEquals(
                    "from index 'OrderByCompanyCountryIndex' as o where shipTo_country = \$p0 select { order : o, company : load(o.company) }",
                    $docQuery->toString()
                );

                $result = $docQuery->toList();

                $this->assertCount(1, $result);
                $this->assertEquals("HR", $result[0]->getCompany()->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function order(string $country, string $city): Order
    {
        $address = new Address();
        $address->setCountry($country);
        $address->setCity($city);

        $order = new Order();
        $order->setCompany("companies/1");
        $order->setShipTo($address);
        return $order;
    }
}
