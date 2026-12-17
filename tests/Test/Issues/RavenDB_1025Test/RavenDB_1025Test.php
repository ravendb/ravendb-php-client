<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1025Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_1025Test extends RemoteTestBase
{
    public function testCanSaveAndProject(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $myClass = new MyClass();
                $myClass->setIndex(1);
                $myClass->setStatistics([1, 3, 4]);
                $session->store($myClass);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(MyClass::class)
                    ->waitForNonStaleResults()
                    ->selectFields(MyClass::class, "index", "S")
                    ->single();

                $this->assertNotNull($results->getStatistics());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
