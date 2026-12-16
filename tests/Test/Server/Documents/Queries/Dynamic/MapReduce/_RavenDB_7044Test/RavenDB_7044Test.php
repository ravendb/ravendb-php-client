<?php

namespace tests\RavenDB\Test\Server\Documents\Queries\Dynamic\MapReduce\_RavenDB_7044Test;

use DateTime;
use DateTimeZone;
use RavenDB\Documents\Operations\Indexes\GetIndexesOperation;
use tests\RavenDB\RemoteTestBase;

class RavenDB_7044Test extends RemoteTestBase
{
    public function testCanFilterByPropertyOfCompositeGroupByKey(): void
    {
        $store = $this->getDocumentStore();
        try {
            $today = new DateTime("now", new DateTimeZone("UTC"));
            $tomorrow = (clone $today)->modify("+1 day");

            $session = $store->openSession();
            try {
                foreach ([[$today, false], [$today, true], [$tomorrow, false], [$tomorrow, false]] as [$dueDate, $completed]) {
                    $task = new ToDoTask();
                    $task->setDueDate($dueDate);
                    $task->setCompleted($completed);
                    $session->store($task);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tasksPerDay = $session->query(ToDoTask::class)
                    ->whereEquals("completed", false)
                    ->groupBy("dueDate", "completed")
                    ->selectKey("dueDate")
                    ->selectCount("tasksPerDate")
                    ->ofType(TasksPerDate::class)
                    ->toList();

                $this->assertCount(2, $tasksPerDay);

                usort($tasksPerDay, fn(TasksPerDate $a, TasksPerDate $b) => $a->getTasksPerDate() <=> $b->getTasksPerDate());

                $this->assertEquals($today->format("Y-m-d H:i:s"), $tasksPerDay[0]->getDueDate()->format("Y-m-d H:i:s"));
                $this->assertEquals(1, $tasksPerDay[0]->getTasksPerDate());

                $this->assertEquals($tomorrow->format("Y-m-d H:i:s"), $tasksPerDay[1]->getDueDate()->format("Y-m-d H:i:s"));
                $this->assertEquals(2, $tasksPerDay[1]->getTasksPerDate());
            } finally {
                $session->close();
            }

            $indexDefinitions = $store->maintenance()->send(new GetIndexesOperation(0, 10));

            $this->assertCount(1, $indexDefinitions);
            $this->assertEquals("Auto/ToDoTasks/ByCountReducedBycompletedAnddueDate", $indexDefinitions[0]->getName());
        } finally {
            $store->close();
        }
    }
}
