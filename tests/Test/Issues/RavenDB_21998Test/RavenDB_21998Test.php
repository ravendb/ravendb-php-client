<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21998Test;

use RavenDB\Constants\Indexes;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Documents\Queries\Timings\QueryInspectionNode;
use RavenDB\Documents\Queries\Timings\QueryTimings;
use RavenDB\ServerWide\DatabaseRecord;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21998Test extends RemoteTestBase
{
    private const NUMBER_OF_QUESTIONS = 100;

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings[Indexes::INDEXING_STATIC_SEARCH_ENGINE_TYPE] = "Corax";
        $dbRecord->setSettings($settings);
    }

    public function testAssertNoSortingWhenThereAreNoTermsInOrderByField(): void
    {
        $store = $this->getStoreWithQuestions();
        try {
            $session = $store->openSession();
            try {
                $timings = new QueryTimings();
                $results = $session->query(Question::class, DummyIndex::class)
                    ->timings($timings)
                    ->whereEquals("community", "SomeCommunity")
                    ->orderByDescending("createdAt")
                    ->toList();

                $queryPlan = $timings->getQueryPlan();
                $this->assertInstanceOf(QueryInspectionNode::class, $queryPlan);
                $this->assertStringNotContainsStringIgnoringCase("sorting", $queryPlan->getOperation());
                $this->assertCount(self::NUMBER_OF_QUESTIONS, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAssertOnlyFieldsWithNoTermsAreSkipped(): void
    {
        $store = $this->getStoreWithQuestions();
        try {
            $session = $store->openSession();
            try {
                $timings = new QueryTimings();
                $results = $session->query(Question::class, DummyIndex::class)
                    ->timings($timings)
                    ->whereEquals("community", "SomeCommunity")
                    ->orderBy("someValue")
                    ->orderBy("createdAt")
                    ->toList();

                $queryPlan = $timings->getQueryPlan();
                $this->assertInstanceOf(QueryInspectionNode::class, $queryPlan);
                $this->assertStringNotContainsStringIgnoringCase("SortingMultiMatch", $queryPlan->getOperation());
                $this->assertStringContainsStringIgnoringCase("SortingMatch", $queryPlan->getOperation());
                $this->assertInstanceOf(QueryInspectionNode::class, $queryPlan->getChildren()[0]);
                $this->assertCount(self::NUMBER_OF_QUESTIONS, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function getStoreWithQuestions(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        $session = $store->openSession();
        try {
            for ($i = 1; $i <= self::NUMBER_OF_QUESTIONS; $i++) {
                $question = new Question();
                $question->setCommunity("SomeCommunity");
                $question->setSomeValue($i);
                $session->store($question);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $store->operations()
            ->sendAsync(new PatchByQueryOperation("from Questions update { delete this.createdAt; }"))
            ->waitForCompletion();

        (new DummyIndex())->execute($store);
        $this->waitForIndexing($store);

        return $store;
    }
}
