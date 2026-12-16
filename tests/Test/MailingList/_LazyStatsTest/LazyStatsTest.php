<?php

namespace tests\RavenDB\Test\MailingList\_LazyStatsTest;

use DateTime;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class LazyStatsTest extends RemoteTestBase
{
    public function testCanGetTotalResultsFromStatisticsOnLazySearchAgainstDynamicIndexNonLazy(): void
    {
        $this->assertStatisticsOnSearch(null);
    }

    public function testCanGetTotalResultsFromStatisticsOnLazySearchAgainstStaticIndexNonLazy(): void
    {
        $this->assertStatisticsOnSearch(UserByFirstName::class);
    }

    private function assertStatisticsOnSearch(?string $indexClass): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserByFirstName())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setFirstName("Ayende");
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(User::class, $indexClass)
                    ->waitForNonStaleResults()
                    ->take(15)
                    ->toList();

                $stats = new QueryStatistics();
                $results = $session->query(User::class, $indexClass)
                    ->statistics($stats)
                    ->waitForNonStaleResults()
                    ->whereEquals("firstName", "Ayende")
                    ->take(8)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals((new DateTime())->format("Y"), $stats->getIndexTimestamp()->format("Y"));
                $this->assertGreaterThan(0, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
