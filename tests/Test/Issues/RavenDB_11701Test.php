<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\Employee;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_11701Test extends RemoteTestBase
{
    public function testRawQueryIncludeCounterByPropertyWithoutAliasNotation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1 => "Aviv", 2 => "Jerry", 3 => "Bob"] as $i => $firstName) {
                    $order = new Order();
                    $order->setEmployee("employees/$i-A");
                    $session->store($order, "orders/$i-A");

                    $employee = new Employee();
                    $employee->setFirstName($firstName);
                    $session->store($employee, "employees/$i-A");
                }

                $session->countersFor("employees/1-A")->increment("Downloads", 100);
                $session->countersFor("employees/2-A")->increment("Downloads", 200);
                $session->countersFor("employees/3-A")->increment("Downloads", 300);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()
                    ->rawQuery(Order::class, "from Orders include counters(employee, \$p0)")
                    ->addParameter("p0", "Downloads")
                    ->toList();

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $this->assertEquals(100, $session->countersFor("employees/1-A")->get("Downloads"));
                $this->assertEquals(200, $session->countersFor("employees/2-A")->get("Downloads"));
                $this->assertEquals(300, $session->countersFor("employees/3-A")->get("Downloads"));

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
