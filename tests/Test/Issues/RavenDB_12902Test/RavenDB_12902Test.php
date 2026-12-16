<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12902Test;

use RavenDB\Documents\Queries\Facets\FacetResult;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Utils\AtomicInteger;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12902Test extends RemoteTestBase
{
    public function testAfterAggregationQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new UsersByName());

            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $stats = new QueryStatistics();

                /** @var array<FacetResult> $results */
                $results = $session->query(User::class, UsersByName::class)
                    ->statistics($stats)
                    ->addAfterQueryExecutedListener(function ($x) use ($counter) {
                        $counter->incrementAndGet();
                    })
                    ->whereEquals("name", "Doe")
                    ->aggregateBy(function ($x) {
                        return $x->byField("name")->sumOn("count");
                    })
                    ->execute();

                $this->assertCount(1, $results);

                $this->assertCount(0, $results["name"]->getValues());

                $this->assertNotNull($stats);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAfterSuggestionQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new UsersByName());
            $session = $store->openSession();

            try {
                $counter = new AtomicInteger();

                $stats = new QueryStatistics();

                $results = $session->query(User::class, UsersByName::class)
                        ->statistics($stats)
                        ->addAfterQueryExecutedListener(function($x) use ($counter) {
                            $counter->incrementAndGet();
                        })
                        ->suggestUsing(function($x) { return $x->byField("name", "Orin"); })
                        ->execute();

                $this->assertCount(1, $results);
                $this->assertCount(0, $results["name"]->getSuggestions());
                $this->assertNotNull($stats);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAfterLazyQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $stats = new QueryStatistics();

                $results = $session->query(User::class)
                    ->addAfterQueryExecutedListener(function ($x) use ($counter) {
                        $counter->incrementAndGet();
                    })
                    ->statistics($stats)
                    ->whereEquals("name", "Doe")
                    ->lazily()
                    ->getValue();

                $this->assertEmpty($results);

                $this->assertNotNull($stats);

                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAfterLazyAggregationQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {

            $store->executeIndex(new UsersByName());

            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $stats = new QueryStatistics();

                $results = $session->query(User::class, UsersByName::class)
                    ->statistics($stats)
                    ->addAfterQueryExecutedListener(function ($x) use ($counter) {
                        $counter->incrementAndGet();
                    })
                    ->whereEquals("name", "Doe")
                    ->aggregateBy(function ($x) {
                        return $x->byField("name")->sumOn("count");
                    })
                    ->executeLazy()
                    ->getValue();

                $this->assertCount(1, $results);

                $this->assertCount(0, $results["name"]->getValues());
                $this->assertNotNull($stats);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAfterLazySuggestionQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new UsersByName());

            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $stats = new QueryStatistics();

                $results = $session->query(User::class, UsersByName::class)
                    ->addAfterQueryExecutedListener(function ($x) use ($counter) {
                        $counter->incrementAndGet();
                    })
                    ->statistics($stats)
                    ->suggestUsing(function ($x) { return $x->byField("name", "Orin"); })
                    ->executeLazy()
                    ->getValue();

                $this->assertCount(1, $results);
                $this->assertCount(0, $results["name"]->getSuggestions());
                $this->assertNotNull($stats);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetValidStatisticsInAggregationQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new UsersByName());

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(User::class, UsersByName::class)
                    ->statistics($stats)
                    ->whereEquals("name", "Doe")
                    ->aggregateBy(function ($x) {
                        return $x->byField("name")->sumOn("count");
                    })
                    ->execute();

                $this->assertNotNull($stats->getIndexName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetValidStatisticsInSuggestionQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndex(new UsersByName());

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session
                    ->query(User::class, UsersByName::class)
                    ->statistics($stats)
                    ->suggestUsing(function ($x) {
                        return $x->byField("name", "Orin");
                    })
                    ->execute();

                $this->assertNotNull($stats->getIndexName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
