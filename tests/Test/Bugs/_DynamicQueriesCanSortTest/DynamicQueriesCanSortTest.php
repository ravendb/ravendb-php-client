<?php

namespace tests\RavenDB\Test\Bugs\_DynamicQueriesCanSortTest;

use tests\RavenDB\RemoteTestBase;

class DynamicQueriesCanSortTest extends RemoteTestBase
{
    public function testCanSortOnDynamicIndexOnFieldWhichWeDontQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $item = new Item();
                    $item->setValue($i);
                    $session->store($item);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var Item[] $items */
                $items = $session->advanced()->documentQuery(Item::class)
                    ->addOrder("value", true)
                    ->toArray();

                $this->assertEquals([4, 3, 2, 1, 0], array_map(fn(Item $item) => $item->getValue(), $items));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
