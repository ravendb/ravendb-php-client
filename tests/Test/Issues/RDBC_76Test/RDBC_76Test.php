<?php

namespace tests\RavenDB\Test\Issues\RDBC_76Test;

use tests\RavenDB\RemoteTestBase;

class RDBC_76Test extends RemoteTestBase
{
    public function testEmptyEnumerableInContainsAnyShouldYieldNoResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setValue(10);
                $item->setNames(["Bob", "John"]);
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $items = $session->query(Item::class)
                    ->containsAny("names", [])
                    ->toList();
                $this->assertCount(0, $items);

                $items = $session->query(Item::class)
                    ->containsAny("names", ["Bob"])
                    ->toList();
                $this->assertCount(1, $items);

                $items = $session->query(Item::class)
                    ->containsAny("names", [])
                    ->andAlso()
                    ->whereEquals("value", 10)
                    ->toList();
                $this->assertCount(0, $items);

                $items = $session->query(Item::class)
                    ->containsAny("names", [])
                    ->orElse()
                    ->whereEquals("value", 10)
                    ->toList();
                $this->assertCount(1, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
