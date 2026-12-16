<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Utils\AtomicInteger;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10638Test extends RemoteTestBase
{
    public function testAfterQueryExecutedShouldBeExecutedOnlyOnce(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $results = $session->query(User::class)
                    ->addAfterQueryExecutedListener(fn($result) => $counter->incrementAndGet())
                    ->whereEquals("name", "Doe")
                    ->toList();

                $this->assertCount(0, $results);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $counter = new AtomicInteger();

                $query = $session->advanced()->documentQuery(User::class);
                $query->addAfterQueryExecutedListener(fn($result) => $counter->incrementAndGet());

                $results = $query->whereEquals("name", "Doe")->toList();

                $this->assertCount(0, $results);
                $this->assertEquals(1, $counter->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
