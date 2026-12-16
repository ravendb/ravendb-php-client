<?php

namespace tests\RavenDB\Test\MailingList\_RavenDbPutTest;

class Book
{
    private ?string $id = null;
    private ?string $oldId = null;
    private ?string $name = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getOldId(): ?string
    {
        return $this->oldId;
    }

    public function setOldId(?string $oldId): void
    {
        $this->oldId = $oldId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
