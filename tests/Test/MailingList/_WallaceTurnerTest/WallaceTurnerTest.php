<?php

namespace tests\RavenDB\Test\MailingList\_WallaceTurnerTest;

use tests\RavenDB\RemoteTestBase;

class WallaceTurnerTest extends RemoteTestBase
{
    public function testShouldBeAbleToQueryUsingNull(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DataResult_ByAddress())->execute($store);

            $session = $store->openSession();
            try {
                $dataResult = new DataResult();
                $dataResult->setSiteId("t108137341");
                $session->store($dataResult);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var DataResult $dataResult */
                $dataResult = $session->query(DataResult::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("siteId", "t108137341")
                    ->first();
                $this->assertNull($dataResult->getState());

                $results = $session->query(DataResult::class)
                    ->whereEquals("state", null)
                    ->waitForNonStaleResults()
                    ->toList();
                $this->assertNotEmpty($results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
