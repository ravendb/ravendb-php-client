<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3543Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_3543Test extends RemoteTestBase
{
    public function testSortHints_should_be_recorde_at_most_once_for_each_field(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Leads_Index())->execute($store);

            $session = $store->openSession();
            try {
                foreach ([0, 1] as $value) {
                    $session->store(new Lead(new Status($value)));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(Lead::class, Leads_Index::class)
                    ->waitForNonStaleResults()
                    ->whereNotEquals("status_value", 0)
                    ->toList();

                $this->assertCount(1, $result);
                foreach ($result as $item) {
                    $this->assertNotEquals(0, $item->getStatus()->getValue());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
