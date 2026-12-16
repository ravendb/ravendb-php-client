<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8806Test;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8806Test extends RemoteTestBase
{
    public function testCan_stream_dynamic_query(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (['Joe', 'Dave', 'Joe'] as $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = 0;
                foreach ($session->advanced()->stream($session->advanced()->documentQuery(User::class)) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
                $this->assertEquals(3, $count);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = 0;
                $query = $session->advanced()->documentQuery(User::class)->search('name', 'j*');
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(User::class, $result->getDocument());
                    $count++;
                }
                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = 0;
                $query = $session->query(User::class)
                    ->groupBy('name')
                    ->selectKey('name')
                    ->selectCount()
                    ->ofType(Result::class);
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(Result::class, $result->getDocument());
                    $count++;
                }
                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
