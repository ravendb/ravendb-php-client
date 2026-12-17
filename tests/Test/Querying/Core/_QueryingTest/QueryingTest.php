<?php

namespace tests\RavenDB\Test\Querying\Core\_QueryingTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Camera;
use tests\RavenDB\Test\Querying\Core\Entities\CameraCost;
use tests\RavenDB\Test\Querying\Core\Entities\CameraFacets;
use tests\RavenDB\Test\Querying\Core\Entities\Company;

class QueryingTest extends RemoteTestBase
{
    public function testCanProcessLongQueryString(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $company1 = new Company();
                $company1->setName("Async Company #1");
                $session->store($company1, "companies/1");

                $company2 = new Company();
                $company2->setName("Async Company #2");
                $session->store($company2, "companies/2");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("Test");
            $indexDefinition->setMaps(["from doc in docs.Companies select new { doc.name }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));
            $this->waitForIndexing($store);

            $query = "FROM INDEX 'Test' WHERE";
            while (strlen($query) < 16 * 1024) {
                $query .= " (name = 'Async Company #1') OR";
            }
            $query .= " (name = 'Async Company #2') LIMIT 50 OFFSET 0";

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->advanced()->rawQuery(Company::class, $query)
                    ->statistics($stats)
                    ->toList();

                $this->assertEquals(2, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            CameraFacets::storeCamerasAndFacetSetup($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $facetResults = $session->query(Camera::class, CameraCost::class)
                    ->aggregateUsing("facets/CameraFacets")
                    ->execute();

                $this->assertSame(CameraFacets::ALL_CAMERAS_COUNTS, CameraFacets::countsOf($facetResults));
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $r1 = $session->query(Camera::class, CameraCost::class)
                    ->whereLessThan("cost", 200)
                    ->aggregateUsing("facets/CameraFacets")
                    ->execute();

                $r2 = $session->query(Camera::class, CameraCost::class)
                    ->whereLessThan("megapixels", 3)
                    ->aggregateUsing("facets/CameraFacets")
                    ->execute();

                $this->assertSame([
                    "manufacturer" => ["manufacturer1" => 1, "manufacturer2" => 1],
                    "cost" => [
                        "cost <= 200" => 2,
                        "cost >= 300 and cost <= 400" => 0,
                        "cost >= 500 and cost <= 600" => 0,
                        "cost >= 700 and cost <= 800" => 0,
                        "cost >= 900" => 0,
                    ],
                    "megapixels" => [
                        "megapixels <= 3" => 2,
                        "megapixels >= 4 and megapixels <= 7" => 0,
                        "megapixels >= 8 and megapixels <= 10" => 0,
                        "megapixels >= 11" => 0,
                    ],
                ], CameraFacets::countsOf($r1));

                $this->assertSame([
                    "manufacturer" => ["manufacturer1" => 2, "manufacturer2" => 1],
                    "cost" => [
                        "cost <= 200" => 3,
                        "cost >= 300 and cost <= 400" => 0,
                        "cost >= 500 and cost <= 600" => 0,
                        "cost >= 700 and cost <= 800" => 0,
                        "cost >= 900" => 0,
                    ],
                    "megapixels" => [
                        "megapixels <= 3" => 3,
                        "megapixels >= 4 and megapixels <= 7" => 0,
                        "megapixels >= 8 and megapixels <= 10" => 0,
                        "megapixels >= 11" => 0,
                    ],
                ], CameraFacets::countsOf($r2));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
