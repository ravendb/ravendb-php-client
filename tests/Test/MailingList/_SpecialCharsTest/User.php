<?php

namespace tests\RavenDB\Test\MailingList\_SpecialCharsTest;

class User
{
    private ?string $id = null;
    private ?string $lastName = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }
}
