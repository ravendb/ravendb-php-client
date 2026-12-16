<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11461Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_11461Test extends RemoteTestBase
{
    public function testCanQueryOnTwoBools(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $team = new Team();
                $team->setGreen(true);
                $team->setYellow(true);
                $team->setName("Green And Yellow");
                $session->store($team);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $teams = $session->query(Team::class)
                    ->whereEquals("yellow", true)
                    ->andAlso()
                    ->whereEquals("green", true)
                    ->toList();
                $this->assertNotEmpty($teams);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
