<?php

namespace tests\RavenDB\Test\MailingList\_WhereStringEqualsInCollectionTest;

class MyEntity
{
    private ?string $id = null;
    private ?string $stringData = null;
    private ?array $stringCollection = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStringData(): ?string
    {
        return $this->stringData;
    }

    public function setStringData(?string $stringData): void
    {
        $this->stringData = $stringData;
    }

    public function getStringCollection(): ?array
    {
        return $this->stringCollection;
    }

    public function setStringCollection(?array $stringCollection): void
    {
        $this->stringCollection = $stringCollection;
    }
}
