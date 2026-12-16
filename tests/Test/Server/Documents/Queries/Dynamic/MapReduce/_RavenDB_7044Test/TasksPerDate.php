<?php

namespace tests\RavenDB\Test\Server\Documents\Queries\Dynamic\MapReduce\_RavenDB_7044Test;

use DateTimeInterface;

class TasksPerDate
{
    private ?DateTimeInterface $dueDate = null;
    private ?int $tasksPerDate = null;

    public function getDueDate(): ?DateTimeInterface
    {
        return $this->dueDate;
    }

    public function setDueDate(?DateTimeInterface $dueDate): void
    {
        $this->dueDate = $dueDate;
    }

    public function getTasksPerDate(): ?int
    {
        return $this->tasksPerDate;
    }

    public function setTasksPerDate(?int $tasksPerDate): void
    {
        $this->tasksPerDate = $tasksPerDate;
    }
}
