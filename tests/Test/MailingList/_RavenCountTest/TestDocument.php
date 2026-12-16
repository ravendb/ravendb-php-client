<?php

namespace tests\RavenDB\Test\MailingList\_RavenCountTest;

class TestDocument
{
    private ?string $id = null;
    private ?string $prop1 = null;
    private ?string $prop2 = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getProp1(): ?string
    {
        return $this->prop1;
    }

    public function setProp1(?string $prop1): void
    {
        $this->prop1 = $prop1;
    }

    public function getProp2(): ?string
    {
        return $this->prop2;
    }

    public function setProp2(?string $prop2): void
    {
        $this->prop2 = $prop2;
    }
}
