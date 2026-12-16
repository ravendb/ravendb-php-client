<?php

namespace tests\RavenDB\Test\MailingList\_AlgirdasTest;

use DateTimeInterface;

class ObjectWithDate
{
    private ?string $id = null;
    private ?DateTimeInterface $utcDate = null;
    private ?DateTimeInterface $localDate = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getUtcDate(): ?DateTimeInterface
    {
        return $this->utcDate;
    }

    public function setUtcDate(?DateTimeInterface $utcDate): void
    {
        $this->utcDate = $utcDate;
    }

    public function getLocalDate(): ?DateTimeInterface
    {
        return $this->localDate;
    }

    public function setLocalDate(?DateTimeInterface $localDate): void
    {
        $this->localDate = $localDate;
    }
}
