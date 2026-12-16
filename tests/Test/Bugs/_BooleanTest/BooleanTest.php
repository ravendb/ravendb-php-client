<?php

namespace tests\RavenDB\Test\Bugs\_BooleanTest;

use tests\RavenDB\RemoteTestBase;

class BooleanTest extends RemoteTestBase
{
    public function testCanQueryOnNegation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setActive(false);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(1, $session->query(User::class)
                    ->whereEquals("active", false)
                    ->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
