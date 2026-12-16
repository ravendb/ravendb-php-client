<?php

namespace tests\RavenDB\Test\MailingList\_SkippedResultsTest;

class Provider
{
    private ?string $name = null;
    private ?string $zip = null;
    private ?array $categories = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function setZip(?string $zip): void
    {
        $this->zip = $zip;
    }

    public function getCategories(): ?array
    {
        return $this->categories;
    }

    public function setCategories(?array $categories): void
    {
        $this->categories = $categories;
    }
}
