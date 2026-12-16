<?php

namespace tests\RavenDB\Test\Bugs\_StatsOnDynamicQueriesTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class StatsOnDynamicQueriesTest extends RemoteTestBase
{
    public function testWillGiveStats(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(User::class)
                    ->statistics($stats)
                    ->whereEquals("email", "ayende")
                    ->toArray();

                $this->assertNotEquals(0, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWillGiveStatsForLuceneQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $query = $session->advanced()->documentQuery(User::class)
                    ->statistics($stats)
                    ->whereLucene("email", "ayende")
                    ->waitForNonStaleResults();

                $query->toArray();

                $this->assertNotEquals(0, $stats->getTotalResults());
                $this->assertEquals($stats->getTotalResults(), $query->getQueryResult()->getTotalResults());
                $this->assertEquals("Auto/Users/BySearch(email)", $stats->getIndexName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUser(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $user = new User();
            $user->setAge(15);
            $user->setEmail("ayende");
            $session->store($user);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
