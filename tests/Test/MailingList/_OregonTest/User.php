<?php

namespace tests\RavenDB\Test\MailingList\_OregonTest;

class User
{
    private ?string $lastName = null;

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }
}
