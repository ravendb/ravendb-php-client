<?php

namespace tests\RavenDB\Test\Querying\Core\_CachingOfLongQueriesTest;

use tests\RavenDB\RemoteTestBase;

class CachingOfLongQueriesTest extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $val = str_repeat("a", 2048);

            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setVal($val);
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotEmpty($session->query(Item::class)->whereEquals("val", $val)->toList());

                $val = str_repeat("b", 2048);
                $this->assertEmpty($session->query(Item::class)->whereEquals("val", $val)->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
