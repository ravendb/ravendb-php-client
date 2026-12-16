<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10067Test;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\Infrastructure\Orders\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10067Test extends RemoteTestBase
{
    public function testNodeTagWillNotBeEmpty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(Company::class)
                    ->statistics($stats)
                    ->toList();

                $this->assertNotNull($stats->getNodeTag());

                $stats = new QueryStatistics();
                $session->query(Company::class)
                    ->statistics($stats)
                    ->whereEquals("name", "HR")
                    ->toList();

                $this->assertNotNull($stats->getNodeTag());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
