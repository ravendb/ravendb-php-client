<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17636Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_17636Test extends RemoteTestBase
{
    public function testCanUseFilterQueryOnMapReduce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Employee::create("Jane", null, true, 20), "emps/jane");
                $session->store(Employee::create("Mark", "emps/jane", false, 33), "emps/mark");
                $session->store(Employee::create("Sandra", "emps/jane", true, 35), "emps/sandra");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $summary = $session->advanced()
                    ->rawQuery(Summary::class, "from Employees group by manager filter Count == 2 select count(), manager")
                    ->singleOrDefault();
                $this->assertEquals("emps/jane", $summary->getManager());
                $this->assertEquals(2, $summary->getCount());

                $summary = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->groupBy("manager")
                    ->filter(function ($b) {
                        $b->equals("Count", 2);
                    })
                    ->selectKey("manager")
                    ->selectCount()
                    ->ofType(Summary::class)
                    ->singleOrDefault();
                $this->assertEquals("emps/jane", $summary->getManager());
                $this->assertEquals(2, $summary->getCount());

                $summary = $session->advanced()
                    ->rawQuery(Summary::class, 'from Employees group by manager filter Count == $count select count(), manager')
                    ->addParameter("count", 2)
                    ->singleOrDefault();
                $this->assertEquals("emps/jane", $summary->getManager());
                $this->assertEquals(2, $summary->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
