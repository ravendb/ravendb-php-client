<?php

namespace tests\RavenDB\Test\MailingList\_ProjectioOfMissingPropTest;

use tests\RavenDB\RemoteTestBase;

class ProjectioOfMissingPropTest extends RemoteTestBase
{
    public function testCanProjectArrayPropThatIsMissingInDoc(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Item(), "items/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tags = $session->query(Item::class)
                    ->selectFields(null, "tags")
                    ->toList();

                $this->assertEquals([null], $tags);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
