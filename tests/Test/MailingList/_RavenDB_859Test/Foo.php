<?php

namespace tests\RavenDB\Test\MailingList\_RavenDB_859Test;

class Foo
{
    private ?string $id = null;
    private ?array $bars = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getBars(): ?array
    {
        return $this->bars;
    }

    public function setBars(?array $bars): void
    {
        $this->bars = $bars;
    }
}
