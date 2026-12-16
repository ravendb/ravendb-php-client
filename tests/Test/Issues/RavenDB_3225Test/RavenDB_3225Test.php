<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3225Test;

use DateTime;
use DateTimeZone;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3225Test extends RemoteTestBase
{
    public function testDateTimeMultipleTermsQueryShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $data = [
                    ["X", "B1", "C1", "2000-01-10 09:30:44"],
                    ["X", "B2", "C2", "2001-01-10 09:30:44"],
                    ["X", "B3", "C3", "2002-02-10 09:30:44"],
                    ["Y", "B4", "C4", "2003-03-10 09:30:44"],
                    ["Y", "B5", "C5", "2004-04-10 09:30:44"],
                ];
                foreach ($data as [$a, $b, $c, $created]) {
                    $testDataObject = new TestDataObject();
                    $testDataObject->setA($a);
                    $testDataObject->setB($b);
                    $testDataObject->setC($c);
                    $testDataObject->setCreated(new DateTime($created, new DateTimeZone("UTC")));
                    $session->store($testDataObject);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $query = $session->query(TestDataObject::class)
                    ->statistics($stats)
                    ->whereIn("a", ["X"])
                    ->andAlso()
                    ->whereGreaterThanOrEqual("created", new DateTime("2001-01-01 08:01:12", new DateTimeZone("UTC")));

                $this->waitForIndexing($store);

                $results = $query->toList();
                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
