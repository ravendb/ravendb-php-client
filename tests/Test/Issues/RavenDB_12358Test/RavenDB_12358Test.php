<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12358Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12358Test extends RemoteTestBase
{
    public function testProjectionReturnsAllNull(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new MyDoc());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(MyDoc::class)
                    ->orderBy("id()")
                    ->selectFields(WithHasValue::class, new QueryData(["nullableInt"], ["someProp"]))
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertNotNull($results[0]);
                $this->assertNull($results[0]->getSomeProp());
                $this->assertNull($results[0]->getHasValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
