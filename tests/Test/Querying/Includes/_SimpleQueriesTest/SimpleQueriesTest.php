<?php

namespace tests\RavenDB\Test\Querying\Includes\_SimpleQueriesTest;

use PHPUnit\Framework\Attributes\DataProvider;
use tests\RavenDB\Infrastructure\Orders\Employee;
use tests\RavenDB\RemoteTestBase;

class SimpleQueriesTest extends RemoteTestBase
{
    public static function includeQueries(): array
    {
        return [
            ["from Employees where firstName = 'Phoebe' include reportsTo"],
            ["from Employees as e where e.firstName = 'Phoebe' include e.reportsTo"],
            ["from Employees where firstName = 'Oscar' include reportsTo"],
            ["
declare function project(e){
    include(e.reportsTo)
    return e;
}
from Employees as e
where e.firstName = 'Oscar'
select project(e)"],
        ];
    }

    #[DataProvider('includeQueries')]
    public function testIncludes(string $query): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $oscar = new Employee();
                $oscar->setFirstName("Oscar");
                $oscar->setLastName("Aharon-Eini");
                $session->store($oscar);

                $phoebe = new Employee();
                $phoebe->setFirstName("Phoebe");
                $phoebe->setLastName("Eini");
                $phoebe->setReportsTo($oscar->getId());
                $session->store($phoebe);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $employees = $session->advanced()->rawQuery(Employee::class, $query)->toList();

                $this->assertCount(1, $employees);
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                if ($employees[0]->getReportsTo() !== null) {
                    $session->load(Employee::class, $employees[0]->getReportsTo());
                }

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
