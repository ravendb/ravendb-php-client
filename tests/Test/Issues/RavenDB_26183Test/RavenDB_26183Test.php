<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26183Test;

use DateTimeImmutable;
use DateTimeZone;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\RavenDocumentQuery;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class RavenDB_26183Test extends RemoteTestBase
{
    public function testBackwardCompatibility_ExplicitParameterStillWorks(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utc("1990-01-01"), self::utc("2000-01-01"), self::utc("2020-01-01"));

            $session = $store->openSession();
            try {
                $employees = $session->advanced()
                    ->rawQuery(Employee::class, 'from Employees where hiredAt >= $cutoff')
                    ->addParameter("cutoff", self::utc("1995-01-01"))
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(2, $employees);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Now_LessThanOrEqual(): void
    {
        self::skipIfNowAndTodayAreNotSupported();

        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utcNow("-1 day"), self::utcNow("-1 hour"), self::utcNow("+1 year"));

            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereLessThanOrEqual("hiredAt", RavenDocumentQuery::now())
                    ->waitForNonStaleResults();

                $this->assertEquals("from 'Employees' where hiredAt <= now()", $query->toString());
                $this->assertCount(2, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Now_GreaterThanOrEqual(): void
    {
        self::skipIfNowAndTodayAreNotSupported();

        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utcNow("-1 day"), self::utcNow("+1 year"));

            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereGreaterThanOrEqual("hiredAt", RavenDocumentQuery::now())
                    ->waitForNonStaleResults();

                $this->assertEquals("from 'Employees' where hiredAt >= now()", $query->toString());
                $this->assertCount(1, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Today_LessThan(): void
    {
        self::skipIfNowAndTodayAreNotSupported();

        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utcNow("-2 days"), self::utcNow("-1 day"), self::utcNow("+1 year"));

            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereLessThan("hiredAt", RavenDocumentQuery::today())
                    ->waitForNonStaleResults();

                $this->assertEquals("from 'Employees' where hiredAt < today()", $query->toString());
                $this->assertCount(2, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Today_GreaterThanOrEqual(): void
    {
        self::skipIfNowAndTodayAreNotSupported();

        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utcNow("-2 days"), self::utcNow("+1 year"));

            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereGreaterThanOrEqual("hiredAt", RavenDocumentQuery::today())
                    ->waitForNonStaleResults();

                $this->assertEquals("from 'Employees' where hiredAt >= today()", $query->toString());
                $this->assertCount(1, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Now_WhereEquals(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereEquals("hiredAt", RavenDocumentQuery::now());

                $this->assertEquals("from 'Employees' where hiredAt = now()", $query->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Today_WhereEquals(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereEquals("hiredAt", RavenDocumentQuery::today());

                $this->assertEquals("from 'Employees' where hiredAt = today()", $query->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQuery_Now_AllComparisonOperators_GenerateCorrectRql(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = fn() => $session->advanced()->documentQuery(Employee::class);

                $this->assertEquals("from 'Employees' where hiredAt > now()", $query()->whereGreaterThan("hiredAt", RavenDocumentQuery::now())->toString());
                $this->assertEquals("from 'Employees' where hiredAt >= now()", $query()->whereGreaterThanOrEqual("hiredAt", RavenDocumentQuery::now())->toString());
                $this->assertEquals("from 'Employees' where hiredAt < now()", $query()->whereLessThan("hiredAt", RavenDocumentQuery::now())->toString());
                $this->assertEquals("from 'Employees' where hiredAt <= now()", $query()->whereLessThanOrEqual("hiredAt", RavenDocumentQuery::now())->toString());
                $this->assertEquals("from 'Employees' where hiredAt = now()", $query()->whereEquals("hiredAt", RavenDocumentQuery::now())->toString());
                $this->assertEquals("from 'Employees' where hiredAt != now()", $query()->whereNotEquals("hiredAt", RavenDocumentQuery::now())->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testNow_WithOffset_DocumentQuery_ReturnsCorrectDocuments(): void
    {
        self::skipIfNowAndTodayAreNotSupported();

        $store = $this->getDocumentStore();
        try {
            $this->storeEmployees($store, self::utcNow("-1 day"), self::utcNow("+5 days"), self::utcNow("+20 days"));

            $session = $store->openSession();
            try {
                $employees = $session->advanced()
                    ->documentQuery(Employee::class)
                    ->whereLessThanOrEqual("hiredAt", RavenDocumentQuery::now("+7d"))
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(2, $employees);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeEmployees(DocumentStoreInterface $store, DateTimeImmutable ...$hiredAts): void
    {
        $session = $store->openSession();
        try {
            foreach ($hiredAts as $hiredAt) {
                $session->store(new Employee($hiredAt));
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function utc(string $date): DateTimeImmutable
    {
        return new DateTimeImmutable($date, new DateTimeZone("UTC"));
    }

    private static function utcNow(string $modifier): DateTimeImmutable
    {
        return self::utc("now")->modify($modifier);
    }

    private static function skipIfNowAndTodayAreNotSupported(): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            self::markTestSkipped("now() and today() in RQL require RavenDB 7.2");
        }
    }
}
