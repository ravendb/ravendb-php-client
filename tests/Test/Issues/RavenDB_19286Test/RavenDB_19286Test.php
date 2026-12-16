<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19286Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_19286Test extends RemoteTestBase
{
    public function testCanDoStringRangeQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Zoof", "Aoof"] as $name) {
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
                $this->assertCount(1, $session->query(User::class)->whereEquals("name", "Zoof")->toList());
                $this->assertCount(1, $session->query(User::class)->whereLessThan("name", "Zoof")->toList());
                $this->assertCount(2, $session->query(User::class)->whereLessThanOrEqual("name", "Zoof")->toList());
                $this->assertCount(0, $session->query(User::class)->whereGreaterThan("name", "Zoof")->toList());
                $this->assertCount(1, $session->query(User::class)->whereGreaterThanOrEqual("name", "Zoof")->toList());
                $this->assertCount(1, $session->query(User::class)->whereNotEquals("name", "Zoof")->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
