<?php

namespace tests\RavenDB\Test\Issues\_RavenDB_17636Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\Spatial\SpatialRelation;
use RavenDB\Documents\Queries\FilterFactoryInterface;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Documents\Queries\Spatial\SpatialCriteriaFactory;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17636Test extends RemoteTestBase
{
    public function testCanUseFilterWithCollectionQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insert($store, $this->getDatabaseItems());

            $session = $store->openSession();
            try {
                $result = $session->advanced()->rawQuery(Employee::class, "from Employees filter name = 'Jane'")->singleOrDefault();
                $this->assertEquals("Jane", $result->getName());

                $result = $session->advanced()->documentQuery(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("name", "Jane");
                    })
                    ->singleOrDefault();
                $this->assertEquals("Jane", $result->getName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $result = $session->advanced()->rawQuery(Employee::class, "from Employees filter active = false")
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Mark", $result->getName());
                $this->assertEquals(3, $stats->getScannedResults());

                $stats = new QueryStatistics();
                $result = $session->advanced()->documentQuery(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", false);
                    })
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Mark", $result->getName());
                $this->assertEquals(3, $stats->getScannedResults());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $result = $session->advanced()->rawQuery(Employee::class, "from Employees filter active = true filter_limit 1")
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Jane", $result->getName());
                $this->assertEquals(1, $stats->getScannedResults());

                $stats = new QueryStatistics();
                $result = $session->advanced()->documentQuery(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", true);
                    }, 1)
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Jane", $result->getName());
                $this->assertEquals(1, $stats->getScannedResults());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees filter name = $name')
                    ->addParameter("name", "Jane")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees as e filter e.name = $name')
                    ->addParameter("name", "Jane")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, "declare function check(r) { return r.name[0] == 'J'} from Employees as e filter check(e)")
                    ->addParameter("name", "Jane")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'declare function check(r) { return r.name[0] == $prefix} from Employees as e filter check(e)')
                    ->addParameter("name", "Jane")
                    ->addParameter("prefix", "J")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'declare function check(r, prefix) { return r.name[0] == prefix} from Employees as e filter check(e, $prefix)')
                    ->addParameter("name", "Jane")
                    ->addParameter("prefix", "J")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseFilterQueryOnMapIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $location = new Location();
            $location->setLatitude(47.623473);
            $location->setLongitude(-122.306009);
            $items = $this->getDatabaseItems();
            $items["emps/frank"] = $this->employee("Frank", "emps/jane", true, 51, $location);
            $this->insert($store, $items);

            $session = $store->openSession();
            try {
                $emp = $session->advanced()->rawQuery(Employee::class, "from Employees where active = true filter name = 'Jane'")->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->documentQuery(Employee::class)
                    ->whereEquals("active", true)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("name", "Jane");
                    })
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $stats = new QueryStatistics();
                $emp = $session->advanced()->rawQuery(Employee::class, "from Employees where exists(name) filter age = 51")
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Frank", $emp->getName());
                $this->assertEquals(4, $stats->getScannedResults());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $emp = $session->advanced()->rawQuery(Employee::class, "from Employees order by name filter active = false")
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Mark", $emp->getName());
                $this->assertEquals(4, $stats->getScannedResults());

                $stats = new QueryStatistics();
                $emp = $session->advanced()->documentQuery(Employee::class)
                    ->orderBy("name")
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", false);
                    })
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Mark", $emp->getName());
                $this->assertEquals(4, $stats->getScannedResults());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $emp = $session->advanced()->rawQuery(Employee::class, "from Employees order by name desc filter active = true filter_limit 1")
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Sandra", $emp->getName());
                $this->assertEquals(1, $stats->getScannedResults());

                $stats = new QueryStatistics();
                $emp = $session->advanced()->documentQuery(Employee::class)
                    ->orderByDescending("name")
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", true);
                    }, 1)
                    ->statistics($stats)
                    ->singleOrDefault();
                $this->assertEquals("Sandra", $emp->getName());
                $this->assertEquals(1, $stats->getScannedResults());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees where active = $active filter name = $name')
                    ->addParameter("name", "Jane")
                    ->addParameter("active", true)
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees as e where e.active = true filter e.name = $name')
                    ->addParameter("name", "Jane")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, "declare function check(r) { return r.name[0] == 'J'} from Employees as e where e.active = true filter check(e)")
                    ->addParameter("name", "Jane")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'declare function check(r) { return r.name[0] == $prefix} from Employees as e where e.active = true filter check(e)')
                    ->addParameter("name", "Jane")
                    ->addParameter("prefix", "J")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'declare function check(r, prefix) { return r.name[0] == prefix} from Employees as e where e.active = true filter check(e, $prefix)')
                    ->addParameter("name", "Jane")
                    ->addParameter("prefix", "J")
                    ->singleOrDefault();
                $this->assertEquals("Jane", $emp->getName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees as e where e.active = $active load e.manager as m filter e.name = $name and m.name = $manager')
                    ->addParameter("manager", "Jane")
                    ->addParameter("name", "Sandra")
                    ->addParameter("active", true)
                    ->singleOrDefault();
                $this->assertEquals("Sandra", $emp->getName());

                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees as e where e.active = true load e.manager as m filter e.name = $name and m.name = $manager')
                    ->addParameter("manager", "Mark")
                    ->addParameter("name", "Sandra")
                    ->singleOrDefault();
                $this->assertNull($emp?->getName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $projection = $session->advanced()->rawQuery(Projection::class, 'from Employees as e where e.active = true load e.manager as m filter e.name = $name and m.name = $manager select e.name, m.name as managerName')
                    ->addParameter("manager", "Jane")
                    ->addParameter("name", "Sandra")
                    ->singleOrDefault();
                $this->assertEquals("Sandra", $projection->getName());
                $this->assertEquals("Jane", $projection->getManagerName());

                $projection = $session->advanced()->rawQuery(Projection::class, 'from Employees as e where e.active = true load e.manager as m filter e.name = $name and m.name = $manager select { name: e.name, managerName: m.name }')
                    ->addParameter("manager", "Mark")
                    ->addParameter("name", "Sandra")
                    ->singleOrDefault();
                $this->assertNull($projection?->getName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $shape = "POLYGON((-122.32246398925781 47.643055992166275,-122.32795715332031 47.62917538239487,-122.33207702636719 47.60904194838943,-122.32109069824219 47.595846873927044,-122.31422424316406 47.594920778814824,-122.30701446533203 47.58959541384278,-122.28538513183594 47.59029005739745,-122.27989196777344 47.620382422330565,-122.28401184082031 47.62454769305083,-122.27645874023438 47.632414521155376,-122.27577209472656 47.6421307328982,-122.29328155517578 47.64536906863988,-122.32246398925781 47.643055992166275))";

                $emp = $session->advanced()->rawQuery(Employee::class, 'from Employees where spatial.within(spatial.point(location.latitude, location.longitude), spatial.wkt($wkt)) filter name = \'Frank\'')
                    ->addParameter("wkt", $shape)
                    ->singleOrDefault();
                $this->assertEquals("Frank", $emp->getName());

                $emp = $session->advanced()->documentQuery(Employee::class)
                    ->spatial(new PointField("location.latitude", "location.longitude"), function (SpatialCriteriaFactory $f) use ($shape) {
                        return $f->relatesToShape($shape, SpatialRelation::within());
                    })
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("name", "Frank");
                    })
                    ->singleOrDefault();
                $this->assertEquals("Frank", $emp->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testInvalidFilterQueriesInLinq(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insert($store, $this->getDatabaseItems());

            $session = $store->openSession();
            try {
                $this->expectException(IllegalStateException::class);

                $session->query(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", true);
                    })
                    ->intersect()
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("name", "test");
                    })
                    ->toList();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseFilterQueryOnMapReduce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insert($store, $this->getDatabaseItems());

            $session = $store->openSession();
            try {
                $summary = $session->advanced()->rawQuery(Summary::class, "from Employees group by manager filter Count == 2 select count() as count, manager")
                    ->singleOrDefault();
                $this->assertEquals("emps/jane", $summary->getManager());
                $this->assertEquals(2, $summary->getCount());

                $summary = $session->advanced()->documentQuery(Employee::class)
                    ->groupBy("manager")
                    ->selectKey("manager")
                    ->selectCount("count")
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("Count", 2);
                    })
                    ->ofType(Summary::class)
                    ->singleOrDefault();
                $this->assertEquals("emps/jane", $summary->getManager());
                $this->assertEquals(2, $summary->getCount());

                $summary = $session->advanced()->rawQuery(Summary::class, 'from Employees group by manager filter Count == $count select count() as count, manager')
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

    public function testExtendedLinqTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insert($store, $this->getDatabaseItems());

            $session = $store->openSession();
            try {
                $employee = $session->query(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("active", true);
                    })
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->equals("name", "Jane");
                    })
                    ->singleOrDefault();
                $this->assertNotNull($employee);
                $this->assertEquals("Jane", $employee->getName());

                $employees = $session->query(Employee::class)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->greaterThanOrEqual("age", 30)->andAlso()->lessThanOrEqual("age", 40);
                    })
                    ->toList();
                $this->assertAgesBetween30And40($employees);

                $employees = $session->query(Employee::class)
                    ->whereGreaterThanOrEqual("age", 30)
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->lessThanOrEqual("age", 40);
                    })
                    ->toList();
                $this->assertAgesBetween30And40($employees);

                $employees = $session->query(Employee::class)
                    ->whereGreaterThanOrEqual("age", 30)
                    ->andAlso()
                    ->openSubclause()
                    ->whereGreaterThanOrEqual("age", 30)
                    ->orElse()
                    ->whereGreaterThan("age", 30)
                    ->closeSubclause()
                    ->filter(function (FilterFactoryInterface $f) {
                        $f->lessThanOrEqual("age", 40)
                            ->andAlso()
                            ->openSubclause()
                            ->lessThanOrEqual("age", 40)
                            ->orElse()
                            ->lessThan("age", 40)
                            ->closeSubclause();
                    })
                    ->toList();
                $this->assertAgesBetween30And40($employees);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertAgesBetween30And40($employees): void
    {
        $this->assertCount(2, $employees);
        foreach ($employees as $employee) {
            $this->assertGreaterThanOrEqual(30, $employee->getAge());
            $this->assertLessThanOrEqual(40, $employee->getAge());
        }
    }

    private function getDatabaseItems(): array
    {
        return [
            "emps/jane" => $this->employee("Jane", null, true, 20),
            "emps/mark" => $this->employee("Mark", "emps/jane", false, 33),
            "emps/sandra" => $this->employee("Sandra", "emps/jane", true, 35),
        ];
    }

    private function employee(string $name, ?string $manager, bool $active, int $age, ?Location $location = null): Employee
    {
        $employee = new Employee();
        $employee->setName($name);
        $employee->setManager($manager);
        $employee->setActive($active);
        $employee->setAge($age);
        $employee->setLocation($location);
        return $employee;
    }

    private function insert(DocumentStoreInterface $store, array $items): void
    {
        $session = $store->openSession();
        try {
            foreach ($items as $id => $employee) {
                $session->store($employee, $id);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
