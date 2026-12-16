<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10637Test;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10637Test extends RemoteTestBase
{
    public function testLazyQueryStatsTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $docsIndex = new DocsIndex();
            $docsIndex->execute($store);

            $session = $store->openSession();
            try {
                $session->store(new Doc());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $lazyCount = $session->query(Doc::class, DocsIndex::class)
                    ->statistics($stats)
                    ->countLazily()
                    ->getValue();

                $this->assertEquals(1, $lazyCount);
                $this->assertEquals($docsIndex->getIndexName(), $stats->getIndexName());
                $this->assertNotNull($stats->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
