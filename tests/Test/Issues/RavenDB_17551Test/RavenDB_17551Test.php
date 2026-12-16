<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17551Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_17551Test extends RemoteTestBase
{
    public function testCanUseOffsetWithCollectionQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $item = new Item();
                    $item->setI($i);
                    $session->store($item, "items/");
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(3, $session->advanced()->rawQuery(Item::class, "from @all_docs")->take(3)->skip(2)->toList());
                $this->assertCount(2, $session->advanced()->rawQuery(Item::class, "from @all_docs")->take(3)->skip(3)->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
