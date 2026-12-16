<?php

namespace tests\RavenDB\Test\MailingList;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\RemoteTestBase;

class KwoodardTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->setUseOptimisticConcurrency(true);
    }

    public function testCanSetUseOptimisticConcurrencyGlobally(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->assertTrue($session->advanced()->isUseOptimisticConcurrency());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
