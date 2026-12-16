<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17018Test extends RemoteTestBase
{
    public function testNullCompareExchangeValuesDoNotBreakTotalDocumentsSizeAccumulating(): void
    {
        $store = $this->getDocumentStore();
        try {
            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());

            $session = $store->openSession($sessionOptions);
            try {
                $address = $session->advanced()->clusterTransaction()->getCompareExchangeValue(Address::class, "companies/hr");
                $this->assertNull($address);

                $addresses = $session->advanced()->clusterTransaction()->getCompareExchangeValues(Address::class, ["companies/hr", "companies/cf"]);

                $this->assertTrue($addresses->offsetExists("companies/hr"));
                $this->assertTrue($addresses->offsetExists("companies/cf"));
                $this->assertNull($addresses["companies/hr"]);
                $this->assertNull($addresses["companies/cf"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
