<?php

namespace tests\RavenDB\Test\MailingList\_AsyncTest;

use tests\RavenDB\RemoteTestBase;

class AsyncTest extends RemoteTestBase
{
    public function testSyncQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $results = $session->query(Dummy::class)->toList();
                $this->assertCount(0, $results);

                $results = $session->query(Dummy::class)->toList();
                $this->assertCount(0, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryWithWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $dummy = new Dummy();
                $dummy->setName("oren");
                $session->store($dummy);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(Dummy::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "oren")
                    ->toList();

                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
