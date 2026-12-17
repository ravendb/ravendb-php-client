<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12357Test;

use RavenDB\Documents\Queries\QueryData;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\Type\StringArray;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12357Test extends RemoteTestBase
{
    private string $searchEngine = "Lucene";

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings["Indexing.Static.SearchEngineType"] = $this->searchEngine;
        $settings["Indexing.Auto.SearchEngineType"] = $this->searchEngine;
        $dbRecord->setSettings($settings);
    }

    public function testTestProjectingNullProperty2(): void
    {
        foreach (["Lucene", "Corax"] as $searchEngine) {
            $this->searchEngine = $searchEngine;

            $store = $this->getDocumentStore();
            try {
                $session = $store->openSession();
                try {
                    $session->store(new MyDoc(), "MyDocs/1");
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $session = $store->openSession();
                try {
                    $fields = StringArray::fromArray([null, "id()"], true);
                    $query = $session->query(MyDoc::class)
                        ->orderBy("id()")
                        ->selectFields(WithHasValue::class, new QueryData($fields, ["someProp", "docId"]));

                    $this->assertEquals("from 'MyDocs' order by id() select null as someProp, id() as docId", $query->toString());

                    $results = $query->toList();

                    $this->assertCount(1, $results);
                    $this->assertNull($results[0]->getSomeProp());
                    $this->assertNull($results[0]->getHasValue());
                    if ($searchEngine == "Corax") {
                        $this->assertEqualsIgnoringCase("MyDocs/1", $results[0]->getDocId());
                    } else {
                        $this->assertEquals("MyDocs/1", $results[0]->getDocId());
                    }
                } finally {
                    $session->close();
                }
            } finally {
                $store->close();
            }
        }
    }
}
