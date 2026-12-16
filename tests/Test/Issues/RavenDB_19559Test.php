<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\CompareExchange\GetCompareExchangeValueOperation;
use RavenDB\Documents\Operations\CompareExchange\PutCompareExchangeValueOperation;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19559Test extends RemoteTestBase
{
    public function testCanUseArraysInCompareExchange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());

            $session = $store->openSession($sessionOptions);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("key2", ["1", "2", "3"]);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession($sessionOptions);
            try {
                $value = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, "key2");
                $this->assertEquals(["1", "2", "3"], $value->getValue());

                $array = &$value->getValue();
                $array[2] = "4";

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession($sessionOptions);
            try {
                $value = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, "key2");
                $this->assertEquals(["1", "2", "4"], $value->getValue());
            } finally {
                $session->close();
            }

            $result1 = $store->operations()->send(new PutCompareExchangeValueOperation("key1", ["1", "2", "3"], 0));
            $this->assertEquals(["1", "2", "3"], $result1->getValue());

            $result2 = $store->operations()->send(new GetCompareExchangeValueOperation(null, "key1"));
            $this->assertEquals(["1", "2", "3"], $result2->getValue());
        } finally {
            $store->close();
        }
    }
}
