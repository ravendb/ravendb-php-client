<?php

namespace tests\RavenDB\Test\Client\Changes\_AuthenticationChangesTest;

use RavenDB\Documents\Changes\DocumentChange;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class AuthenticationChangesTest extends RemoteTestBase
{
    public function testChangesWithAuthentication(): void
    {
        $store = $this->getSecuredDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forDocument("users/1");
            $observable->subscribe(function (DocumentChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$list) {
                return count($list) > 0;
            }));

            $this->assertEquals("users/1", $list[0]->getId());
            $this->assertTrue($list[0]->getType()->isPut());
            $this->assertNotNull($list[0]->getChangeVector());
        } finally {
            $store->close();
        }
    }
}
