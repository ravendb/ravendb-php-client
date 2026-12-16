<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13869Test;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13869Test extends RemoteTestBase
{
    public function testMissingFieldDataShouldNotBeStoredDuringStreamingQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName('John');
                $user->setLastName('Doh');
                $session->store($user, 'users/1');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $stream = $session->advanced()->stream($session->query(Person::class, UsersIndex::class));

                $session->store($stream->current()->getDocument(), 'users/2');
                $stream->next();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNull($session->load(User::class, 'users/2')->getLastName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
