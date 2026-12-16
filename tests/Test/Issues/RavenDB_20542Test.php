<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_20542Test extends RemoteTestBase
{
    public function testAddLongSkipToLinq(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["AA", "BB", "CC"] as $name) {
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
                $users = $session->query(User::class)->skip(1)->toList();
                $this->assertCount(2, $users);

                $users = $session->query(User::class)->skip(PHP_INT_MAX)->toList();
                $this->assertCount(0, $users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
