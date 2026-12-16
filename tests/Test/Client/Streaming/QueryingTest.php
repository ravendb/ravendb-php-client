<?php

namespace tests\RavenDB\Test\Client\Streaming;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest\Users_ByName;

class QueryingTest extends RemoteTestBase
{
    public function testCanStreamQueryResult(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByName())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 30; $i++) {
                    $user = new User();
                    $user->setName('Name' . $i);
                    $session->store($user, 'users/' . $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $count = iterator_count($session->advanced()->stream($session->query(User::class, Users_ByName::class)));
            } finally {
                $session->close();
            }

            $this->assertEquals(30, $count);
        } finally {
            $store->close();
        }
    }
}
