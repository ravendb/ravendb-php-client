<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12573Test;

use RavenDB\Documents\Queries\QueryData;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12573Test extends RemoteTestBase
{
    public function testCanGetDistinctResultWithSkipAndProjection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(self::employee("Israel"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $results = self::countries($session, $stats, "UK", 1, null);
                $this->assertCount(0, $results);
                $this->assertEquals(0, $stats->getTotalResults());

                $stats = new QueryStatistics();
                $results = self::countries($session, $stats, "Israel", 1, null);
                $this->assertCount(0, $results);
                $this->assertEquals(1, $stats->getTotalResults());

                $stats = new QueryStatistics();
                $results = self::countries($session, $stats, "Israel", null, null);
                $this->assertCount(1, $results);
                $this->assertEquals(1, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetDistinctResultWithSkipAndProjectionMultipleDocuments(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Israel", "USA"] as $country) {
                    for ($i = 0; $i < 10; $i++) {
                        $session->store(self::employee($country));
                    }
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $results = self::countries($session, $stats, "Israel", 1, 1);
                $this->assertCount(0, $results);
                $this->assertEquals(10, $stats->getTotalResults());

                $stats = new QueryStatistics();
                $results = self::countries($session, $stats, "Israel", 0, 1);
                $this->assertCount(1, $results);
                $this->assertEquals(10, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function countries(DocumentSessionInterface $session, QueryStatistics &$stats, string $country, ?int $skip, ?int $take): array
    {
        $query = $session->query(Employee::class)
            ->statistics($stats)
            ->waitForNonStaleResults()
            ->whereEquals("address.country", $country);

        if ($skip !== null) {
            $query = $query->skip($skip);
        }
        if ($take !== null) {
            $query = $query->take($take);
        }

        return $query
            ->selectFields(CountryProjection::class, new QueryData(["address.country"], ["country"]))
            ->distinct()
            ->toList();
    }

    private static function employee(string $country): Employee
    {
        $address = new Address();
        $address->setCountry($country);

        $employee = new Employee();
        $employee->setAddress($address);
        return $employee;
    }
}
