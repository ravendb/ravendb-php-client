<?php

namespace tests\RavenDB\Test\MailingList\_PhilJonesProjectionsTest;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class PhilJonesProjectionsTest extends RemoteTestBase
{
    public function testWorkWithRealTypes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $items = $session->query(Offer::class)
                    ->whereEquals("tripId", "trips/1234")
                    ->orderBy("name")
                    ->selectFields(SelectListItem::class, new QueryData(["name", "id"], ["text", "value"]))
                    ->toList();

                $this->assertEmpty($items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
