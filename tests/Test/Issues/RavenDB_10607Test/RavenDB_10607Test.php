<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10607Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10607Test extends RemoteTestBase
{
    public function testCanUseCount1(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Location(["locations/10", "locations/20"]));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(Location::class)
                    ->selectFields(Result::class, new QueryData(["id()", "locationParents.Count", "name"], ["id", "depth", "name"]));

                $this->assertEquals("from 'Locations' select id() as id, locationParents.Count as depth, name", $query->toString());

                $result = $query->toList();

                $this->assertCount(1, $result);
                $this->assertEquals(2, $result[0]->getDepth());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
