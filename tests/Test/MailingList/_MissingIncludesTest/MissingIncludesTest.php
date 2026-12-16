<?php

namespace tests\RavenDB\Test\MailingList\_MissingIncludesTest;

use tests\RavenDB\RemoteTestBase;

class MissingIncludesTest extends RemoteTestBase
{
    public function testWontGenerateRequestOnMissingLoad(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setParent("items/2-A");
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->include("parent")->load(Item::class, "items/1-A");

                $this->assertNull($session->load(Item::class, "items/2-A"));
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWontGenerateRequestOnMissingQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setParent("items/2");
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(Item::class)
                    ->include("parent")
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertNull($session->load(Item::class, "items/2"));
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
