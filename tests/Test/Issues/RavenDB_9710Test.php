<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Smuggler\DatabaseSmuggler;
use RavenDB\Documents\Smuggler\DatabaseSmugglerExportOptions;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_9710Test extends RemoteTestBase
{
    public function testShouldBeAbleToUseSmugglerForWithoutDefaultDatabase(): void
    {
        $store = $this->getDocumentStore('smuggler');
        try {
            $storeWithoutDatabase = new DocumentStore($store->getUrls());
            $storeWithoutDatabase->initialize();
            try {
                $smuggler = $storeWithoutDatabase->smuggler()->forDatabase('some-db');
                $this->assertInstanceOf(DatabaseSmuggler::class, $smuggler);

                $this->expectException(IllegalStateException::class);
                $storeWithoutDatabase->smuggler()->export(new DatabaseSmugglerExportOptions(), 'unused.ravendbdump');
            } finally {
                $storeWithoutDatabase->close();
            }
        } finally {
            $store->close();
        }
    }
}
