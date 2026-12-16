<?php

namespace tests\RavenDB\Test\MailingList\_AaronStTest;

use tests\RavenDB\RemoteTestBase;

class AaronStTest extends RemoteTestBase
{
    public function testCanDoDistinctOnProject(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $user = new TesterInfo();
                    $user->setAnonymousId("abc");

                    $mkSession = new MKSession();
                    $mkSession->setUser($user);
                    $session->store($mkSession);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $z = $session->query(MKSession::class)
                    ->waitForNonStaleResults()
                    ->selectFields(null, "user.anonymousId")
                    ->distinct()
                    ->toList();

                $this->assertCount(1, $z);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
