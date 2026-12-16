<?php

namespace tests\RavenDB\Test\MailingList\_WeaveTest;

use tests\RavenDB\RemoteTestBase;

class WeaveTest extends RemoteTestBase
{
    public function testMain(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ($session->query(CalcSystem::class)->toList() as $system) {
                    $session->delete($system);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                foreach ([1 => "TestServer", 2 => "TestServer", 3 => "TestServer2"] as $systemId => $server) {
                    $system = new CalcSystem();
                    $system->setClientID(5);
                    $system->setSystemID($systemId);
                    $system->setInstanceID(1);
                    $system->setServer($server);
                    $session->store($system);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $distinctSystems = $session->query(CalcSystem::class)
                    ->waitForNonStaleResults()
                    ->whereNotEquals("server", "")
                    ->selectFields(null, "server")
                    ->distinct()
                    ->toList();

                $this->assertCount(2, $distinctSystems);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
