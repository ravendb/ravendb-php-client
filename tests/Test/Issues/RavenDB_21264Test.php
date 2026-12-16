<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\Infrastructure\Orders\Employee;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21264Test extends RemoteTestBase
{
    public function testShouldSetSkipStatisticsAccordingly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $indexQuery = $session->advanced()->documentQuery(Employee::class)
                    ->whereStartsWith("firstName", "bob")
                    ->orderBy("birthday")
                    ->getIndexQuery();

                $this->assertTrue($indexQuery->isSkipStatistics());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $indexQuery = $session->advanced()->documentQuery(Employee::class)
                    ->statistics($stats)
                    ->whereStartsWith("firstName", "bob")
                    ->orderBy("birthday")
                    ->getIndexQuery();

                $this->assertFalse($indexQuery->isSkipStatistics());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
