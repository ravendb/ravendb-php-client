<?php

namespace tests\RavenDB\Test\MailingList\_VandierenTest;

class DemoIndexResult
{
    private ?string $id = null;
    private ?string $hash = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function setHash(?string $hash): void
    {
        $this->hash = $hash;
    }
}
