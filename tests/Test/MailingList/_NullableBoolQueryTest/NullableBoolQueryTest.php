<?php

namespace tests\RavenDB\Test\MailingList\_NullableBoolQueryTest;

use tests\RavenDB\RemoteTestBase;

class NullableBoolQueryTest extends RemoteTestBase
{
    public function testCanQuerySimple(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setActive(true);
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotEmpty(
                    $session->query(Item::class)
                        ->waitForNonStaleResults()
                        ->whereEquals("active", true)
                        ->toList()
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
