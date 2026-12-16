<?php

namespace tests\RavenDB\Test\MailingList\_GarrettTest;

use tests\RavenDB\RemoteTestBase;

class GarrettTest extends RemoteTestBase
{
    public function testCanOrderByDictionaryValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $strategyIndividual = new StrategyIndividual();
                $strategyIndividual->setOtherProp("Test");
                $strategyIndividual->setStatistcs([4 => 5.0]);
                $session->store($strategyIndividual);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(StrategyIndividual::class)
                    ->whereEquals("statistcs.4", 0)
                    ->orderBy("statistcs.4")
                    ->toList();

                $this->assertEmpty($results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
