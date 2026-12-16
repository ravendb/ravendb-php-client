<?php

namespace tests\RavenDB\Test\MailingList\_BadQueryTest;

class Entity
{
    private ?string $id = null;
    private ?string $number = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): void
    {
        $this->number = $number;
    }
}
