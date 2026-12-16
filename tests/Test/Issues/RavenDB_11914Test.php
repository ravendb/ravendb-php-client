<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_11914Test extends RemoteTestBase
{
    public function testCanSendOperationsWithSettingExplicitDbName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $other = new DocumentStore();
            $other->setUrls($store->getUrls());
            $other->initialize();
            try {
                $other->operations()->forDatabase($store->getDatabase())->send(
                    new DeleteByQueryOperation("from index 'test' where name = 'arek'"));
                $this->expectNotToPerformAssertions();
            } finally {
                $other->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSendOperationsWithSettingExplicitDbName2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $other = new DocumentStore();
            $other->setUrls($store->getUrls());
            $other->setDatabase("");
            $other->initialize();
            try {
                $other->operations()->forDatabase($store->getDatabase())->send(
                    new DeleteByQueryOperation("from index 'test' where name = 'arek'"));
                $this->expectNotToPerformAssertions();
            } finally {
                $other->close();
            }
        } finally {
            $store->close();
        }
    }
}
