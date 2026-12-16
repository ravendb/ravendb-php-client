<?php

namespace tests\RavenDB\Test\MailingList\_TestRavenIncludesTest;

class IncludedData
{
    private ?string $id = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }
}
