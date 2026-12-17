<?php

namespace tests\RavenDB\Test\Issues\RDoc_662Test;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\Infrastructure\CreateSampleDataOperation;
use tests\RavenDB\Infrastructure\Orders\Employee;
use tests\RavenDB\RemoteTestBase;

class RDoc_662Test extends RemoteTestBase
{
    public function testOfTypeShouldWorkInDocumentQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->maintenance()->send(new CreateSampleDataOperation());

            (new Employees_Query())->execute($store);

            $this->waitForIndexing($store);

            $this->assertOfTypeReturnsTrackedEmployee($store,
                fn(DocumentSessionInterface $session) => $session->query(Employees_QueryResult::class, Employees_Query::class));

            $this->assertOfTypeReturnsTrackedEmployee($store,
                fn(DocumentSessionInterface $session) => $session->advanced()->documentQuery(Employees_QueryResult::class, Employees_Query::class));
        } finally {
            $store->close();
        }
    }

    private function assertOfTypeReturnsTrackedEmployee(DocumentStoreInterface $store, Closure $createQuery): void
    {
        $session = $store->openSession();
        try {
            $this->assertEquals(0, $session->advanced()->getNumberOfRequests());

            /** @var DocumentQueryInterface $query */
            $query = $createQuery($session);
            $employees = $query
                ->search("Query", "King")
                ->ofType(Employee::class)
                ->toList();

            $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            $this->assertCount(1, $employees);

            $employee = $session->load(Employee::class, $employees[0]->getId());

            $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            $this->assertSame($employee, $employees[0]);
        } finally {
            $session->close();
        }
    }
}
