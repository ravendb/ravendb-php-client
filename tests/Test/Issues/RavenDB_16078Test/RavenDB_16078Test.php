<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16078Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_16078Test extends RemoteTestBase
{
    public function testCanStreamMultipleProjectionsOfSameValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Item::create(null, 1, 'items/3'), 'items/1');
                $session->store(Item::create(null, 2, 'items/3'), 'items/2');
                $session->store(Item::create(null, 3, 'items/4'), 'items/3');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(Item::class, 'from Items as i load i.ref as r select r');
                $count = 0;
                foreach ($session->advanced()->stream($query) as $result) {
                    $count++;
                    if ($count != 3) {
                        $this->assertEquals(3, $result->getDocument()->order);
                    } else {
                        // no match for "items/4", returns default value
                        $this->assertEquals(0, $result->getDocument()->order);
                    }
                }
                $this->assertEquals(3, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStreamMultipleProjectionsOfSameValue_AnotherNRE(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Item::create('items/1', 1, 'items/3'));
                $session->store(Item::create('items/2', 2, 'items/1'));
                $session->store(Item::create('items/3', 3, 'items/1'));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(Item::class, 'from Items as i load i.ref as r select r');
                $count = 0;
                foreach ($session->advanced()->stream($query) as $result) {
                    $count++;
                    $item = $result->getDocument();
                    $expectedOrder = match ($item->id) {
                        'items/1' => 1,
                        'items/2' => 2,
                        default => 3,
                    };
                    $this->assertEquals($expectedOrder, $item->order);
                }
                $this->assertEquals(3, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
