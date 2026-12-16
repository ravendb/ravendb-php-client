<?php

namespace tests\RavenDB\Test\MailingList\_JorreTest;

use tests\RavenDB\RemoteTestBase;

class JorreTest extends RemoteTestBase
{
    public function testCanQueryOnNegativeDecimal(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $boats = $session->query(Boat::class)
                    ->whereEquals("weight", -1)
                    ->toList();

                $this->assertEmpty($boats);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
