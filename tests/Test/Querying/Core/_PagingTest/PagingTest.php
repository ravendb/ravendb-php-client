<?php

namespace tests\RavenDB\Test\Querying\Core\_PagingTest;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Company;

class PagingTest extends RemoteTestBase
{
    public function testBasicPaging(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Company1", "Company1", "Company2", "Company3", "Company4", "Company5", "Company6", "ompany7"] as $name) {
                    $company = new Company();
                    $company->setName($name);
                    $session->store($company);
                    $session->saveChanges();
                }

                $stats = new QueryStatistics();
                $companies = $session->query(Company::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->whereStartsWith("name", "Company")
                    ->selectFields(null, "name")
                    ->distinct()
                    ->take(5)
                    ->toList();

                $this->assertEquals(7, $stats->getTotalResults());
                $this->assertEquals(1, $stats->getSkippedResults());
                $this->assertCount(5, $companies);
                foreach (["Company1", "Company2", "Company3", "Company4", "Company5"] as $name) {
                    $this->assertContains($name, $companies);
                }

                $skipped = $stats->getSkippedResults();

                $stats = new QueryStatistics();
                $companies = $session->query(Company::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->whereStartsWith("name", "Company")
                    ->selectFields(null, "name")
                    ->distinct()
                    ->skip(5 + $skipped)
                    ->take(5)
                    ->toList();

                $this->assertEquals(7, $stats->getTotalResults());
                $this->assertEquals(0, $stats->getSkippedResults());
                $this->assertCount(1, $companies);
                $this->assertEquals("Company6", $companies[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
