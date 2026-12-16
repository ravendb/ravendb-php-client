<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3300Test;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3300Test extends RemoteTestBase
{
    public function testExposeResultEtagInStatistics(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(Car::class)
                    ->statistics($stats)
                    ->whereEquals("color", "Blue")
                    ->toList();

                $resultEtag = $stats->getResultEtag();
                $this->assertNotNull($resultEtag);
                $this->assertNotEquals(0, $resultEtag);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
