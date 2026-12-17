<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10504Test;

use RavenDB\ServerWide\DatabaseRecord;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10504Test extends RemoteTestBase
{
    private string $searchEngine = "Lucene";

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings["Indexing.Static.SearchEngineType"] = $this->searchEngine;
        $settings["Indexing.Auto.SearchEngineType"] = $this->searchEngine;
        $dbRecord->setSettings($settings);
    }

    public function testCanSelectIdField(): void
    {
        foreach (["Lucene", "Corax"] as $searchEngine) {
            $this->searchEngine = $searchEngine;

            $store = $this->getDocumentStore();
            try {
                (new DocumentIndex())->execute($store);

                $doc = new Document();
                $doc->setId("myDocuments/123");
                $doc->setName("document");

                $session = $store->openSession();
                try {
                    $session->store($doc);
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $this->waitForIndexing($store);

                $session = $store->openSession();
                try {
                    $docs = $session->advanced()->documentQuery(Document::class, DocumentIndex::class)
                        ->whereEquals("name", "document")
                        ->selectFields(Document::class, "id")
                        ->toList();

                    $this->assertCount(1, $docs);
                    $this->assertNotNull($docs[0]);
                    if ($searchEngine == "Corax") {
                        $this->assertEqualsIgnoringCase($doc->getId(), $docs[0]->getId());
                    } else {
                        $this->assertEquals($doc->getId(), $docs[0]->getId());
                    }
                    $this->assertNull($docs[0]->getName());
                } finally {
                    $session->close();
                }
            } finally {
                $store->close();
            }
        }
    }
}
