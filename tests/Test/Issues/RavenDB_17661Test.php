<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\Revisions\DeleteRevisionsOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17661Test extends RemoteTestBase
{
    public function testCanDeleteFromRevisionsBinWhenRevisionsAreDisabled(): void
    {
        $store = $this->getDocumentStore();
        try {
            $result = $store->maintenance()->send(new DeleteRevisionsOperation(["non-existing-id"]));
            $this->assertEquals(0, $result->getTotalDeletes());
        } finally {
            $store->close();
        }
    }
}
