<?php

namespace tests\RavenDB\Test\MailingList\_TestRavenIncludesTest;

class SampleData
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $includedId = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getIncludedId(): ?string
    {
        return $this->includedId;
    }

    public function setIncludedId(?string $includedId): void
    {
        $this->includedId = $includedId;
    }
}
