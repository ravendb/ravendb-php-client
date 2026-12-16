<?php

namespace tests\RavenDB\Test\Server\Documents\Queries\Dynamic\MapReduce\_RavenDB_7044Test;

use DateTimeInterface;

class ToDoTask
{
    private ?DateTimeInterface $dueDate = null;
    private ?bool $completed = null;

    public function getDueDate(): ?DateTimeInterface
    {
        return $this->dueDate;
    }

    public function setDueDate(?DateTimeInterface $dueDate): void
    {
        $this->dueDate = $dueDate;
    }

    public function getCompleted(): ?bool
    {
        return $this->completed;
    }

    public function setCompleted(?bool $completed): void
    {
        $this->completed = $completed;
    }
}
