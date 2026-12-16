<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1962Test;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_1962Test extends RemoteTestBase
{
    public function testCanExecuteLazyQueriesInAsyncSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 1; $i <= 5; $i++) {
                    $user = new User();
                    $user->setName("Test User #" . $i);
                    $session->store($user, "users/" . $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $q1 = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Test User #1")
                    ->lazily();

                $q2 = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Test User #3")
                    ->lazily();

                $requestTimes = $session->advanced()->eagerly()->executeAllPendingLazyOperations();
                $this->assertNotNull($requestTimes->getTotalClientDuration());
                $this->assertNotNull($requestTimes->getTotalServerDuration());
                $this->assertCount(2, $requestTimes->getDurationBreakdown());

                $this->assertCount(1, $q1->getValue());
                $this->assertCount(1, $q2->getValue());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
