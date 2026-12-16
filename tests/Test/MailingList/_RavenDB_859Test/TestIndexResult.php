<?php

namespace tests\RavenDB\Test\MailingList\_RavenDB_859Test;

class TestIndexResult
{
    private ?string $id = null;
    private ?int $count = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(?int $count): void
    {
        $this->count = $count;
    }
}
