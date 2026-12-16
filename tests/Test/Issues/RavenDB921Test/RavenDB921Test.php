<?php

namespace tests\RavenDB\Test\Issues\RavenDB921Test;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class RavenDB921Test extends RemoteTestBase
{
    public function testHighLevelRemoteStream(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByActive())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 1500; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $count = 0;
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->stream($session->query(User::class, Users_ByActive::class)) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(1500, $count);
        } finally {
            $store->close();
        }
    }

    public function testHighLevelLocalStreamWithFilter(): void
    {
        $store = $this->getDocumentStore();
        try {
            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName('Users/ByActive');
            $indexDefinition->setMaps(['from u in docs.Users select new { u.active }']);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 3000; $i++) {
                    $user = new User();
                    $user->setActive($i % 2 == 0);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $count = 0;
            $session = $store->openSession();
            try {
                $query = $session->query(User::class, Query::index('Users/ByActive'))
                    ->whereEquals('active', true);
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(1500, $count);
        } finally {
            $store->close();
        }
    }
}
