<?php

namespace tests\RavenDB\Test\MailingList\_SkippedResultsTest;

use DateTime;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class SkippedResultsTest extends RemoteTestBase
{
    public function testCanPageWhenUsingNestedPropertyIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 1; $i < 11; $i++) {
                    $session->store($this->createProvider($i));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new NestedPropertyIndex1())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $result = $session->query(Provider::class, NestedPropertyIndex1::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("zip", "97520")
                    ->take(1024)
                    ->toList();

                $this->assertCount(10, $result);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $pageSize = 2;
                $pageNumber = 0;
                $skippedResults = 0;
                $recordsToSkip = 0;
                $providers = [];

                while (true) {
                    $statistics = new QueryStatistics();
                    $result = $session->query(Provider::class, NestedPropertyIndex1::class)
                        ->waitForNonStaleResults()
                        ->statistics($statistics)
                        ->whereEquals("zip", "97520")
                        ->take($pageSize)
                        ->skip($recordsToSkip)
                        ->toList();

                    $providers = array_merge($providers, $result);

                    if (count($result) < $pageSize) {
                        break;
                    }

                    $pageNumber++;
                    $skippedResults += $statistics->getSkippedResults();
                    $recordsToSkip = $pageSize * $pageNumber + $skippedResults;
                }

                $this->assertCount(10, $providers);
                $this->assertEquals(5, $pageNumber);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createProvider(int $i): Provider
    {
        $categories = [];
        for ($j = 0; $j < 3; $j++) {
            $category = new Category();
            $category->setEffectiveFrom(new DateTime());
            $category->setEffectiveThrough(new DateTime());
            $category->setName("a");
            $categories[] = $category;
        }

        $provider = new Provider();
        $provider->setName("Test " . $i);
        $provider->setZip("97520");
        $provider->setCategories($categories);
        return $provider;
    }
}
