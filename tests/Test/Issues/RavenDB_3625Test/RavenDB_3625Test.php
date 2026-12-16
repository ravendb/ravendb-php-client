<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3625Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTaskArray;
use RavenDB\Documents\Indexes\IndexCreation;
use RavenDB\Documents\Operations\Indexes\GetIndexNamesOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3625Test extends RemoteTestBase
{
    public function testCanExecuteMultipleIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            IndexCreation::createIndexes(
                AbstractIndexCreationTaskArray::fromArray([new TestStrIndex(), new TestIntIndex()]),
                $store
            );

            $names = $store->maintenance()->send(new GetIndexNamesOperation(0, 3));

            $this->assertCount(2, $names);
            $this->assertContains("TestIntIndex", $names);
            $this->assertContains("TestStrIndex", $names);
        } finally {
            $store->close();
        }
    }
}
