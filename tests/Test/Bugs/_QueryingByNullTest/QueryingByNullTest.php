<?php

namespace tests\RavenDB\Test\Bugs\_QueryingByNullTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class QueryingByNullTest extends RemoteTestBase
{
    public function testCanQueryByNullUsingLinq(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Person());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("People/ByName");
            $indexDefinition->setMaps(["from doc in docs.People select new { doc.name }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                $count = $session->query(Person::class, Query::index("People/ByName"))
                    ->waitForNonStaleResults()
                    ->whereEquals("name", null)
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
