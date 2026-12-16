<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15166Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_15166Test extends RemoteTestBase
{
    public function testCan_Translate_String_Compare_When_Comparing_Null(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Adam", "Ariel", "Dan", "Rachel"] as $i => $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user, "users/" . ($i + 1));
                }
                $session->saveChanges();

                $results = $session->query(User::class)
                    ->whereGreaterThan("name", null)
                    ->toList();
                $this->assertCount(4, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
