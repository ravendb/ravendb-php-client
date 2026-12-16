<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8646Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_8646Test extends RemoteTestBase
{
    public function testCanStreamQueryWithMapReduceResult(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new ReduceMeByTag())->execute($store);

            $session = $store->openSession();
            try {
                $session->store(ReduceMe::create('Foo', 2));
                $session->store(ReduceMe::create('Foo', 3));
                $session->saveChanges();

                $this->waitForIndexing($store);

                $streamNotEmpty = false;
                foreach ($session->advanced()->stream($session->query(ReduceMe::class, ReduceMeByTag::class)) as $result) {
                    $this->assertEquals(5, $result->getDocument()->amount);
                    $streamNotEmpty = true;
                }
                $this->assertTrue($streamNotEmpty, "Was expecting to have a result in the query stream but didn't get anything.");
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
