<?php

namespace tests\RavenDB\Test\MailingList\_LazyAggregationEmbeddedTest;

use RavenDB\Documents\Queries\Facets\FacetBuilderInterface;
use tests\RavenDB\RemoteTestBase;

class LazyAggregationEmbeddedTest extends RemoteTestBase
{
    public function testLazyAggregation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["tasks/1" => "users/1", "tasks/2" => "users/1", "tasks/3" => "users/2"] as $id => $assigneeId) {
                    $task = new Task();
                    $task->setId($id);
                    $task->setAssigneeId($assigneeId);
                    $session->store($task);
                }
                $session->saveChanges();

                (new TaskIndex())->execute($store);
                $this->waitForIndexing($store);

                $facetValue = $session->query(Task::class, TaskIndex::class)
                    ->aggregateBy(function (FacetBuilderInterface $factory) {
                        $factory->byField("assigneeId")->withDisplayName("AssigneeId");
                    })
                    ->executeLazy()
                    ->getValue();

                $userStatistics = [];
                foreach ($facetValue["AssigneeId"]->getValues() as $value) {
                    $userStatistics[$value->getRange()] = $value->getCount();
                }

                $this->assertEquals(2, $userStatistics["users/1"]);
                $this->assertEquals(1, $userStatistics["users/2"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
