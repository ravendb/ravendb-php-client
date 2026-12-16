<?php

namespace tests\RavenDB\Test\MailingList\_Asger2Test;

use tests\RavenDB\RemoteTestBase;

class Asger2Test extends RemoteTestBase
{
    public function testItFailsButShouldNot(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Roots_ByUserId())->execute($store);

            $session = $store->openSession();
            try {
                $user = new UserReference();
                $user->setId("Users/1");

                $root = new Root();
                $root->setUser($user);

                $session->store($root);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entities = $session->query(Root::class, Roots_ByUserId::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("User_Id", "Users/1")
                    ->toList();

                $this->assertNotEmpty($entities);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
