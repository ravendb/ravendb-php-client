<?php

namespace tests\RavenDB\Test\Client\Streaming;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Session\StreamQueryStatistics;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest\Dog;
use tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest\Users_ByName;
use tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest\Users_ByName_WithoutBoosting;

class QueryStreamingTest extends RemoteTestBase
{
    public function testCanStreamQueryResults_Lucene(): void
    {
        $this->canStreamQueryResults(new Users_ByName());
    }

    public function testCanStreamQueryResults_Corax(): void
    {
        $this->canStreamQueryResults(new Users_ByName_WithoutBoosting());
    }

    private function canStreamQueryResults(AbstractIndexCreationTask $index): void
    {
        $store = $this->getDocumentStore();
        try {
            $index->execute($store);
            $this->storeUsers($store, 200);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $count = 0;
                foreach ($session->advanced()->stream($session->query(User::class, get_class($index))) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
                $this->assertEquals(200, $count);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = 0;
                foreach ($session->advanced()->stream($session->advanced()->documentQuery(User::class, get_class($index))) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
                $this->assertEquals(200, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStreamQueryResults_CustomizeAfterStreamExecuted(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByName())->execute($store);
            $this->storeUsers($store, 200);
            $this->waitForIndexing($store);

            $count = 0;
            $countCallback = function () use (&$count) {
                $count++;
            };

            $session = $store->openSession();
            try {
                $query = $session->query(User::class, Users_ByName::class)
                    ->addAfterStreamExecutedListener($countCallback);
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(200, $count);

            $count = 0;
            $session = $store->openSession();
            try {
                $query = $session->advanced()->documentQuery(User::class, Users_ByName::class)
                    ->addAfterStreamExecutedListener($countCallback);
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(200, $count);
        } finally {
            $store->close();
        }
    }

    public function testCanStreamQueryResultsWithQueryStatistic_Lucene(): void
    {
        $this->canStreamQueryResultsWithQueryStatistics(new Users_ByName());
    }

    public function testCanStreamQueryResultsWithQueryStatistic_Corax(): void
    {
        $this->canStreamQueryResultsWithQueryStatistics(new Users_ByName_WithoutBoosting());
    }

    private function canStreamQueryResultsWithQueryStatistics(AbstractIndexCreationTask $index): void
    {
        $store = $this->getDocumentStore();
        try {
            $index->execute($store);
            $this->storeUsers($store, 100);
            $this->waitForIndexing($store);

            $queries = [
                fn($session) => $session->query(User::class, get_class($index)),
                fn($session) => $session->advanced()->documentQuery(User::class, get_class($index)),
            ];

            foreach ($queries as $createQuery) {
                $session = $store->openSession();
                try {
                    $stats = null;
                    foreach ($session->advanced()->stream($createQuery($session), $stats) as $result) {
                        $this->assertInstanceOf(User::class, $result->getDocument());
                    }

                    $this->assertInstanceOf(StreamQueryStatistics::class, $stats);
                    $this->assertEquals($index->getIndexName(), $stats->getIndexName());
                    $this->assertEquals(100, $stats->getTotalResults());
                    $this->assertEquals((new DateTime())->format('Y'), $stats->getIndexTimestamp()->format('Y'));
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryStreamingLoadIds(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (['dogs/1' => 'users/3', 'dogs/2' => 'users/4', 'dogs/3' => 'users/5'] as $id => $owner) {
                    $dog = new Dog();
                    $dog->owner = $owner;
                    $session->store($dog, $id);
                }
                foreach (['users/3' => 7, 'users/4' => 19, 'users/5' => 13] as $id => $count) {
                    $user = new User();
                    $user->setCount($count);
                    $session->store($user, $id);
                }
                $session->saveChanges();

                $query = $session->advanced()->documentQuery(Dog::class)
                    ->whereIn('id', ['dogs/1', 'dogs/2'])
                    ->orderBy('id');

                $dogs = [];
                foreach ($session->advanced()->stream($query) as $result) {
                    $dogs[] = $result->getDocument();
                }

                $this->assertCount(2, $dogs);
                $this->assertEquals('dogs/1', $dogs[0]->id);
                $this->assertEquals('dogs/2', $dogs[1]->id);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store, int $count): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
                $session->store(new User());
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
