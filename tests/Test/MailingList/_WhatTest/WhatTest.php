<?php

namespace tests\RavenDB\Test\MailingList\_WhatTest;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class WhatTest extends RemoteTestBase
{
    public function testYUNoWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $name = new PersonName();
                $name->setFirst("Slappy");
                $name->setLast("McFuzznutz");

                $user = new User();
                $user->setName($name);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $projection = new QueryData(["name.first", "name.last", "id()"], ["firstName", "lastName", "userId"]);

            $session = $store->openSession();
            try {
                /** @var UserSearchModel[] $results */
                $results = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->selectFields(UserSearchModel::class, $projection)
                    ->toList();

                $this->assertEquals("McFuzznutz", $results[0]->getLastName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var User[] $users */
                $users = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->orderBy("name.last")
                    ->toList();

                $results = array_map(function (User $u) {
                    $model = new UserSearchModel();
                    $model->setFirstName($u->getName()->getFirst());
                    $model->setLastName($u->getName()->getLast());
                    $model->setUserId($u->getId());
                    return $model;
                }, $users);

                $this->assertEquals("McFuzznutz", $results[0]->getLastName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var UserSearchModel[] $results */
                $results = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->orderBy("name.last")
                    ->selectFields(UserSearchModel::class, $projection)
                    ->toList();

                $this->assertEquals("McFuzznutz", $results[0]->getLastName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
