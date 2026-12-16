<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3285Test;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexLockMode;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\SetIndexesLockOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3285Test extends RemoteTestBase
{
    public function testLockIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new IndexEmployee())->execute($store);

            foreach ([
                IndexLockMode::unlock(),
                IndexLockMode::lockedError(),
                IndexLockMode::lockedIgnore(),
                IndexLockMode::lockedIgnore(),
            ] as $mode) {
                $store->maintenance()->send(new SetIndexesLockOperation("IndexEmployee", $mode));

                /** @var IndexDefinition $indexDefinition */
                $indexDefinition = $store->maintenance()->send(new GetIndexOperation("IndexEmployee"));
                $this->assertEquals($mode->getValue(), $indexDefinition->getLockMode()->getValue());
            }
        } finally {
            $store->close();
        }
    }
}
