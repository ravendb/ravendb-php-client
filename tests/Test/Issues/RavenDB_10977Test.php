<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\SessionCreatedEventArgs;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10977Test extends RemoteTestBase
{
    public function testOnSessionCreatedEventWorks(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->addOnSessionCreatedListener(function ($sender, SessionCreatedEventArgs $event) {
                $event->getSession()->setMaxNumberOfRequestsPerSession(999);
                $event->getSession()->getExternalState()["tenant"] = "acme";
            });

            $session = $store->openSession();
            try {
                $this->assertEquals(999, $session->advanced()->getMaxNumberOfRequestsPerSession());
                $this->assertEquals("acme", $session->advanced()->getExternalState()["tenant"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
