<?php

namespace tests\RavenDB\Test\Issues\RavenDB_4706Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_4706Test extends RemoteTestBase
{
    public function testSupportRandomOrder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Fitzchak Yitzchaki", "Oren Eini", "Maxim Buryak", "Grisha Kotler", "Michael Yarichuk"] as $name) {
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
                $users = $session->query(User::class)
                    ->randomOrdering()
                    ->whereNotEquals("name", "Fitzchak Yitzchaki")
                    ->take(2)
                    ->toList();

                $this->assertCount(2, $users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
