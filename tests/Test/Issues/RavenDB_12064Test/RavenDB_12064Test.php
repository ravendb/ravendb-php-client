<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12064Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_12064Test extends RemoteTestBase
{
    public function testShouldGetIdentityPropertyFromFilteredType(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $session = $store->openSession();
            try {
                $session->store(new User());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $query = $session->query(UsersIndexResult::class, UsersIndex::class)
                    ->ofType(User::class)
                    ->selectFields(User::class, "id");

                $this->assertEquals("from index 'indexes/users/default' select id() as id", $query->toString());

                $users = $query->toList();

                $this->assertNotNull($users[0]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOfTypeAfterSelectShouldWorkFine(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex2())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setFriend(new User());
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $query = $session->query(UsersIndex2Result::class, UsersIndex2::class)
                    ->selectFields(null, "friend")
                    ->ofType(UsersIndex2Result::class);

                $this->assertEquals("from index 'indexes/users/default2' select friend", $query->toString());

                $friends = $query->toList();

                $this->assertInstanceOf(UsersIndex2Result::class, $friends[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
