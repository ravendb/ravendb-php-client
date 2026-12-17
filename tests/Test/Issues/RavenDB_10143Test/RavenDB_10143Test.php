<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10143Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_10143Test extends RemoteTestBase
{
    public function testDynamic_select_distinct_query(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 2; $i++) {
                    $user = new User();
                    $user->setName("Arek");
                    $session->store($user);
                }

                $session->saveChanges();

                $results = $session->query(User::class)
                    ->selectFields(null, "name")
                    ->distinct()
                    ->toList();

                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
