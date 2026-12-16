<?php

namespace tests\RavenDB\Test\MailingList\_DecimalQueriesTest;

use tests\RavenDB\RemoteTestBase;

class DecimalQueriesTest extends RemoteTestBase
{
    public function testCanQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $money = new Money();
                $money->setAmount(10.00);
                $session->store($money);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $moneys = $session->query(Money::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("amount", 10.000)
                    ->toList();

                $this->assertNotEmpty($moneys);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
