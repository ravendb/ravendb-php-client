<?php

namespace tests\RavenDB\Test\MailingList\_SpecialCharsTest;

use tests\RavenDB\RemoteTestBase;

class SpecialCharsTest extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $users = $session->query(User::class)
                    ->whereEquals("lastName", "abc&edf")
                    ->toList();

                $this->assertCount(0, $users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
