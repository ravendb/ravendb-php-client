<?php

namespace tests\RavenDB\Test\MailingList\_GeorgiosdTest;

class Org
{
    private ?string $id = null;
    private ?array $sectors = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getSectors(): ?array
    {
        return $this->sectors;
    }

    public function setSectors(?array $sectors): void
    {
        $this->sectors = $sectors;
    }
}
