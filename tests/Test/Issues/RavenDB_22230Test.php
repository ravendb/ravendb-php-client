<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\CompareExchange\GetCompareExchangeValueOperation;
use RavenDB\Documents\Operations\CompareExchange\PutCompareExchangeValueOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22230Test extends RemoteTestBase
{
    public function testTryCreateCompareExchangeWithNonZeroIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $result0 = $store->operations()->send(new PutCompareExchangeValueOperation("key/0", "test", 0));
            $this->assertTrue($result0->isSuccessful());
            $result0 = $store->operations()->send(new PutCompareExchangeValueOperation("key/0", "test0", $result0->getIndex()));
            $this->assertTrue($result0->isSuccessful());
            $value0 = $store->operations()->send(new GetCompareExchangeValueOperation(null, "key/0"))->getValue();
            $this->assertEquals("test0", $value0);

            $result1 = $store->operations()->send(new PutCompareExchangeValueOperation("key/1", "test", 0));
            $this->assertTrue($result1->isSuccessful());
            $result1 = $store->operations()->send(new PutCompareExchangeValueOperation("key/1", "test1", $result1->getIndex() + 1));
            $this->assertFalse($result1->isSuccessful());
            $value1 = $store->operations()->send(new GetCompareExchangeValueOperation(null, "key/1"))->getValue();
            $this->assertEquals("test", $value1);

            $result2 = $store->operations()->send(new PutCompareExchangeValueOperation("key/2", "test", 123));
            $this->assertFalse($result2->isSuccessful());
            $value2 = $store->operations()->send(new GetCompareExchangeValueOperation(null, "key/2"));
            $this->assertNull($value2);
        } finally {
            $store->close();
        }
    }
}
