<?php

namespace tests\RavenDB\Test\MailingList\_TimeZoneQueriesTest;

use DateTimeInterface;

class Item
{
    private ?string $id = null;
    private ?DateTimeInterface $at = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getAt(): ?DateTimeInterface
    {
        return $this->at;
    }

    public function setAt(?DateTimeInterface $at): void
    {
        $this->at = $at;
    }
}
