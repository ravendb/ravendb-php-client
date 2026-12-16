<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16537Test;

use RavenDB\Documents\Session\SessionClosingEventArgs;
use tests\RavenDB\RemoteTestBase;

class RavenDB_16537Test extends RemoteTestBase
{
    public function testCanUseOnSessionClosingEvent(): void
    {
        $store = $this->getDocumentStore();
        try {
            $counter = 0;

            $session = $store->openSession();
            $session->advanced()->addOnSessionClosingListener(
                function ($sender, SessionClosingEventArgs $args) use (&$session, &$counter) {
                    $this->assertSame($session, $sender);
                    $this->assertSame($session, $args->getSession());

                    $counter++;
                }
            );
            $session->close();

            $this->assertEquals(1, $counter);

            $store->addOnSessionClosingListener(function ($sender, $args) use (&$counter) {
                $counter++;
            });

            $store->openSession()->close();

            $this->assertEquals(2, $counter);
        } finally {
            $store->close();
        }
    }
}
