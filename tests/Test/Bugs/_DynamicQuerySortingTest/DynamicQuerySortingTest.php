<?php

namespace tests\RavenDB\Test\Bugs\_DynamicQuerySortingTest;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class DynamicQuerySortingTest extends RemoteTestBase
{
    public function testShouldSelectIndexWhenNoSortingSpecified(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(GameServer::class)
                    ->statistics($stats)
                    ->orderBy("name")
                    ->toList();

                $rawStats = new QueryStatistics();
                $session->advanced()->rawQuery(GameServer::class, "from GameServers order by name asc")
                    ->statistics($rawStats)
                    ->toList();

                $this->assertNotNull($stats->getIndexName());
                $this->assertEquals($stats->getIndexName(), $rawStats->getIndexName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
