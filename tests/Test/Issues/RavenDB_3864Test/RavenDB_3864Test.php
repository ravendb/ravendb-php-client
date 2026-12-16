<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3864Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTaskArray;
use RavenDB\Documents\Indexes\IndexCreation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3864Test extends RemoteTestBase
{
    protected function setUp(): void
    {
        parent::setUp();
        CustomIdInIndexCreationTask::$testFailed = false;
    }

    public function testCanUseConventionsWithCreateIndexesContainer(): void
    {
        $store = $this->getDocumentStore();
        try {
            IndexCreation::createIndexes(
                AbstractIndexCreationTaskArray::fromArray([new CustomIdInIndexCreationTask()]),
                $store,
                $store->getConventions()
            );
            $this->assertFalse(CustomIdInIndexCreationTask::$testFailed);
        } finally {
            $store->close();
        }
    }

    public function testCanUseConventionsWithCreateIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndexes([new CustomIdInIndexCreationTask(), new CustomIdWithNameInIndexCreationTask()]);
            $this->assertFalse(CustomIdInIndexCreationTask::$testFailed);
        } finally {
            $store->close();
        }
    }

    public function testCanUseConventionsWithCreateSideBySideIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->executeIndexes([new CustomIdInIndexCreationTask(), new CustomIdWithNameInIndexCreationTask()]);
            $this->assertFalse(CustomIdInIndexCreationTask::$testFailed);
        } finally {
            $store->close();
        }
    }
}
