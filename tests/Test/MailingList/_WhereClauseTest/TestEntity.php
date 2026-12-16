<?php

namespace tests\RavenDB\Test\MailingList\_WhereClauseTest;

class TestEntity
{
    private ?string $id = null;
    private ?int $intType = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getIntType(): ?int
    {
        return $this->intType;
    }

    public function setIntType(?int $intType): void
    {
        $this->intType = $intType;
    }
}
