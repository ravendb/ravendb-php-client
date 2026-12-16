<?php

namespace tests\RavenDB\Test\MailingList\_DistinctBugTest;

class TestClass
{
    private ?string $id = null;
    private ?string $value = null;
    private ?string $value2 = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }

    public function getValue2(): ?string
    {
        return $this->value2;
    }

    public function setValue2(?string $value2): void
    {
        $this->value2 = $value2;
    }
}
