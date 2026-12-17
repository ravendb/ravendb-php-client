<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12798Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12798Test extends RemoteTestBase
{
    public function testLengthFromArrayToCustomProjectionClass(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Document());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(Document::class)
                    ->selectFields(DocumentProjection::class, new QueryData(["idCollection.Length"], ["idCount"]));

                $this->assertEquals("from 'Documents' select idCollection.Length as idCount", $query->toString());

                $doc = $query->singleOrDefault();

                $this->assertNotNull($doc);
                $this->assertEquals(2, $doc->getIdCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
