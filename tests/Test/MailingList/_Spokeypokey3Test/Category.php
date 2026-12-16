<?php

namespace tests\RavenDB\Test\MailingList\_Spokeypokey3Test;

class Category
{
    private ?string $identifier = null;
    private ?string $name = null;

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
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
