<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17289Test;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17289Test extends RemoteTestBase
{
    private const INDEX_NAME = "NestedJson";

    public function testCanQueryOnComplexWithDates(): void
    {
        $dateNow = new DateTime("2012-12-12");
        $twoDaysLater = new DateTime("2012-12-14");

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $document = new TestDocument();
                $document->setDate($dateNow);
                $document->setList([self::withDate($dateNow), self::withDate($twoDaysLater)]);
                $document->setDictionary(["1" => self::withDate($dateNow), "2" => self::withDate($twoDaysLater)]);
                $document->setDictionary2(["1" => "a"]);
                $document->setDateDictionary(["1" => $dateNow]);
                $session->store($document);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            self::createIndex($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $this->assertCount(1, $session->query(TestDocument::class)->whereEquals("list[].date", $dateNow)->toList());
                $this->assertCount(1, $session->query(TestDocument::class, self::INDEX_NAME)->whereEquals("date", $dateNow)->toList());
                $this->assertCount(1, $session->query(TestDocument::class)->whereEquals("dictionary2[].Value", "a")->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function withDate(DateTime $date): TestDocument
    {
        $document = new TestDocument();
        $document->setDate($date);
        return $document;
    }

    private static function createIndex(DocumentStoreInterface $store): void
    {
        $indexDefinition = new IndexDefinition();
        $indexDefinition->setName(self::INDEX_NAME);
        $indexDefinition->setMaps(["from doc in docs.TestDocuments select new { date = AsJson(doc.dictionary).Select(x => x.Value.date) }"]);

        $store->maintenance()->send(new PutIndexesOperation($indexDefinition));
    }
}
