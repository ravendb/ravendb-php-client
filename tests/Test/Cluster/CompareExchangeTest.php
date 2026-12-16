<?php

namespace tests\RavenDB\Test\Cluster;

use RavenDB\Documents\Operations\CompareExchange\DeleteCompareExchangeValueOperation;
use tests\RavenDB\RemoteTestBase;

class CompareExchangeTest extends RemoteTestBase
{
    public function testDeletingCompareExchangeCommandWhenNotExistShouldReturnFalse(): void
    {
        $store = $this->getDocumentStore();
        try {
            $result = $store->operations()->send(new DeleteCompareExchangeValueOperation(null, "key", 3));
            $this->assertFalse($result->isSuccessful());
        } finally {
            $store->close();
        }
    }
}
