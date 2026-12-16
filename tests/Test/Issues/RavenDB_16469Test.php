<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_16469Test extends RemoteTestBase
{
    public function testCanUseLongCount(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Ayende Rahien");
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $longCount = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->search("name", "Ayende")
                    ->longCount();

                $this->assertEquals(1, $longCount);
                $this->assertEquals("Auto/Users/BySearch(name)", $stats->getIndexName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
