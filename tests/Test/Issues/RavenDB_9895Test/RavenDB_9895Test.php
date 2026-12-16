<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9895Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_9895Test extends RemoteTestBase
{
    public function testTestIntersectTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DocsIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 1; $i <= 10; $i++) {
                    $doc = new Doc();
                    $doc->setId("doc/" . $i);
                    $doc->setStrVal1("Doc" . intdiv($i, 10));
                    $doc->setStrVal2("Doc" . intdiv($i, 5));
                    $session->store($doc);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $result = $session->query(Doc::class, DocsIndex::class)
                    ->whereEquals("strVal1", "Doc0")
                    ->intersect()
                    ->whereEquals("strVal2", "Doc1")
                    ->toList();

                $this->assertCount(5, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
