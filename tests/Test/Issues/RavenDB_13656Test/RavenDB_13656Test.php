<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13656Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13656Test extends RemoteTestBase
{
    public function testCanProjectPropertyCalledLimit(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, 2] as $limit) {
                    $doc = new TestDoc();
                    $doc->setLimit($limit);
                    $session->store($doc);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(TestDoc::class)
                    ->selectFields(LimitProjection::class, new QueryData(["t.'limit'"], ["t.'limit'"], "t"));

                $this->assertEquals("from 'TestDocs' as t select t.'limit'", $query->toString());

                $results = $query->toList();
                $this->assertCount(2, $results);
                $this->assertEquals(1, $results[0]->getLimit());
                $this->assertEquals(2, $results[1]->getLimit());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanProjectPropertyCalledOffset(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, 2] as $offset) {
                    $doc = new TestDoc();
                    $doc->setOffset($offset);
                    $session->store($doc);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(TestDoc::class)
                    ->selectFields(OffsetProjection::class, new QueryData(["t.'offset'"], ["t.'offset'"], "t"));

                $this->assertEquals("from 'TestDocs' as t select t.'offset'", $query->toString());

                $results = $query->toList();
                $this->assertCount(2, $results);
                $this->assertEquals(1, $results[0]->getOffset());
                $this->assertEquals(2, $results[1]->getOffset());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
