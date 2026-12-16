<?php

namespace tests\RavenDB\Test\Bugs\_VeryBigResultSetTest;

use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class VeryBigResultSetTest extends RemoteTestBase
{
    public function testCanGetVeryBigResultSetsEvenThoughItIsBadForYou(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 15000; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $users = $session->query(User::class)
                    ->waitForNonStaleResults(Duration::ofMinutes(1))
                    ->take(20000)
                    ->toArray();

                $this->assertCount(15000, $users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
