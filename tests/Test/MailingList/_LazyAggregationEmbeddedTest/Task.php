<?php

namespace tests\RavenDB\Test\MailingList\_LazyAggregationEmbeddedTest;

class Task
{
    private ?string $id = null;
    private ?string $assigneeId = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getAssigneeId(): ?string
    {
        return $this->assigneeId;
    }

    public function setAssigneeId(?string $assigneeId): void
    {
        $this->assigneeId = $assigneeId;
    }
}
