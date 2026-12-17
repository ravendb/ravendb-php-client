<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8469Test;

use tests\RavenDB\Infrastructure\CreateSampleDataOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8469Test extends RemoteTestBase
{
    public function testResultsFromProjectionShouldNotBeTrackedBySession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->maintenance()->send(new CreateSampleDataOperation());

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $session->advanced()
                    ->rawQuery(null, "declare function upper(o){
  return o.Name.toUpperCase();
}
from Orders as o
where o.ShipTo.City = 'London'
load o.Company as c
select {
    CompanyName: upper(c),
    Employee: o.Employee
}")
                    ->toList();

                $this->assertCount(0, $session->documentsById);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
