<?php

namespace tests\RavenDB\Test\MailingList\_OregonTest;

use tests\RavenDB\RemoteTestBase;

class OregonTest extends RemoteTestBase
{
    public function testCanQueryForOregon(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $users = $session->query(User::class)
                    ->whereEquals("lastName", "OR")
                    ->toList();

                $this->assertEmpty($users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
