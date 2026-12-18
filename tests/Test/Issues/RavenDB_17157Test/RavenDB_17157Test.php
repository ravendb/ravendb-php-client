<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17157Test;

use RavenDB\Documents\Session\IndexesWaitOptsBuilder;
use RavenDB\Documents\Operations\Indexes\DisableIndexOperation;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Documents\Session\SessionCreatedEventArgs;
use RavenDB\Exceptions\RavenTimeoutException;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17157Test extends RemoteTestBase
{
    public function testOnSessionCreatedWaitForIndexesAfterSaveChangesDisableIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userIndex = new UsersIndex();
            $indexName = $userIndex->getIndexName();
            $userIndex->execute($store);

            $store->maintenance()->send(new DisableIndexOperation($indexName));

            $store->addOnSessionCreatedListener(function ($sender, SessionCreatedEventArgs $event) use ($indexName) {
                $event->getSession()->waitForIndexesAfterSaveChanges(function (IndexesWaitOptsBuilder $builder) use ($indexName) {
                    $builder
                        ->withTimeout(Duration::ofMillis(500))
                        ->throwOnTimeout(true)
                        ->waitForIndexes($indexName);
                });
            });

            $session = $store->openSession();
            try {
                $session->store(self::user("Foo"));
                $session->store(self::user("Bar"));

                try {
                    $session->saveChanges();
                    $this->fail("RavenTimeoutException expected");
                } catch (RavenTimeoutException $exception) {
                    $this->assertStringContainsString("total stale indexes: 1 ($indexName)", $exception->getMessage());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOnSessionCreatedWaitForIndexesAfterSaveChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->addOnSessionCreatedListener(function ($sender, SessionCreatedEventArgs $event) {
                $event->getSession()->waitForIndexesAfterSaveChanges();
            });

            (new UsersIndex())->execute($store);

            $session = $store->openSession();
            try {
                $session->store(self::user("Foo"));
                $session->store(self::user("Bar"));
                $session->saveChanges();

                $stats = new QueryStatistics();
                $results = self::queryFoo($session, $stats);
                $this->assertCount(1, $results);
                $this->assertFalse($stats->isStale());

                $session->store(self::user("FooBar"));
                $session->saveChanges();

                $stats = new QueryStatistics();
                $results = self::queryFoo($session, $stats);
                $this->assertCount(2, $results);
                $this->assertFalse($stats->isStale());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function queryFoo($session, QueryStatistics &$stats): array
    {
        return $session->query(User::class, UsersIndex::class)
            ->statistics($stats)
            ->whereStartsWith("MyName", "Foo")
            ->toList();
    }

    private static function user(string $name): User
    {
        $user = new User();
        $user->setName($name);
        return $user;
    }
}
