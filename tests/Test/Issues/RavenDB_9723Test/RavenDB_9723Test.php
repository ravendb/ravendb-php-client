<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9723Test;

use RavenDB\Documents\Operations\Indexes\StartIndexingOperation;
use RavenDB\Documents\Operations\Indexes\StopIndexingOperation;
use RavenDB\Documents\Session\IndexesWaitOptsBuilder;
use RavenDB\Exceptions\RavenTimeoutException;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_9723Test extends RemoteTestBase
{
    public function testShouldWaitUntilIndexProcessesTombstone(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByName())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("foo");
                $session->store($user, "users/1");

                $session->advanced()->waitForIndexesAfterSaveChanges();

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $store->maintenance()->send(new StopIndexingOperation());

            $session = $store->openSession();
            try {
                $session->delete("users/1");

                $session->advanced()->waitForIndexesAfterSaveChanges(function (IndexesWaitOptsBuilder $builder) {
                    $builder->withTimeout(Duration::ofSeconds(1))->throwOnTimeout(true);
                });

                try {
                    $session->saveChanges();
                    $this->fail("Expected RavenTimeoutException since indexing is stopped");
                } catch (RavenTimeoutException $exception) {
                    $this->assertStringContainsString("TimeoutException", $exception->getMessage());
                }
            } finally {
                $session->close();
            }

            $store->maintenance()->send(new StartIndexingOperation());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("foo");
                $session->store($user, "users/1");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->delete("users/1");

                $session->advanced()->waitForIndexesAfterSaveChanges(function (IndexesWaitOptsBuilder $builder) {
                    $builder->withTimeout(Duration::ofSeconds(60))->throwOnTimeout(true);
                });

                $session->saveChanges();

                $users = $session->query(User::class, Users_ByName::class)->toList();

                $this->assertEmpty($users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
