<?php

namespace tests\RavenDB\Test\Issues\RDBC_319Test;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RDBC_319Test extends RemoteTestBase
{
    public function testCanStreamQueryResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 200; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            for ($run = 0; $run < 2; $run++) {
                $count = 0;
                $session = $store->openSession();
                try {
                    $stats = null;
                    foreach ($session->advanced()->stream($session->advanced()->rawQuery(User::class, 'from Users'), $stats) as $result) {
                        $this->assertInstanceOf(User::class, $result->getDocument());
                        $count++;
                    }
                    $this->assertEquals(200, $stats->getTotalResults());
                } finally {
                    $session->close();
                }
                $this->assertEquals(200, $count);
            }
        } finally {
            $store->close();
        }
    }
}
