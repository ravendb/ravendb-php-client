<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10590Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_10590Test extends RemoteTestBase
{
    public function testTestIdQueryTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DocsIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $doc = new Doc();
                    $doc->setId("doc-" . $i);
                    $doc->setStrVal(strval($i));
                    $session->store($doc);
                }
                $session->saveChanges();

                $this->waitForIndexing($store);

                $results = $session->query(Doc::class, DocsIndex::class)
                    ->whereEquals("id", "doc-1")
                    ->selectFields(Doc::class)
                    ->toList();

                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
