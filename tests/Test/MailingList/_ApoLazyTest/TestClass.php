<?php

namespace tests\RavenDB\Test\MailingList\_ApoLazyTest;

class TestClass
{
    private ?string $id = null;
    private ?string $value = null;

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
}
