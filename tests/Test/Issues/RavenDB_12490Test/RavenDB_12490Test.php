<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12490Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_12490Test extends RemoteTestBase
{
    public function testContainsAllWorks(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $entity = new EntityWithArray();
                    $entity->setName("johnny" . $i);
                    $entity->setNumbers(range(0, $i));
                    $entity->setStrings(array_map("strval", range(0, $i)));
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(EntityWithArray::class)
                    ->waitForNonStaleResults()
                    ->containsAll("strings", ["1", "2", "3"])
                    ->toList();
                $this->assertCount(7, $results);

                $this->assertEquals(0, $session->query(EntityWithArray::class)->containsAll("strings", ["1", "2", "555"])->count());
                $this->assertEquals(9, $session->query(EntityWithArray::class)->containsAny("strings", ["1", "2", "555"])->count());
                $this->assertEquals(0, $session->query(EntityWithArray::class)->containsAny("strings", ["333", "222", "555"])->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
