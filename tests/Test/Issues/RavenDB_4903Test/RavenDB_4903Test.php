<?php

namespace tests\RavenDB\Test\Issues\RavenDB_4903Test;

use RavenDB\Documents\Session\IndexesWaitOptsBuilder;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_4903Test extends RemoteTestBase
{
    public function testCanAutomaticallyWaitForIndexesForSpecificIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userByReverseName = new UserByReverseName();
            $userByReverseName->execute($store);

            $session = $store->openSession();
            try {
                $session->advanced()->waitForIndexesAfterSaveChanges(function (IndexesWaitOptsBuilder $builder) use ($userByReverseName) {
                    $builder
                        ->withTimeout(Duration::ofSeconds(30))
                        ->waitForIndexes($userByReverseName->getIndexName());
                });

                $user = new User();
                $user->setName("Oren");
                $session->store($user);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $users = $session->query(User::class, UserByReverseName::class)
                    ->whereEquals("name", "nerO")
                    ->toList();

                $this->assertNotEmpty($users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanAutomaticallyWaitForIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $users = $session->query(User::class)
                    ->whereEquals("name", "Oren")
                    ->toList();

                $this->assertEmpty($users);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->waitForIndexesAfterSaveChanges(function (IndexesWaitOptsBuilder $builder) {
                    $builder->withTimeout(Duration::ofSeconds(30));
                });

                $user = new User();
                $user->setName("Oren");
                $session->store($user);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $users = $session->query(User::class)
                    ->whereEquals("name", "Oren")
                    ->toList();

                $this->assertNotEmpty($users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
