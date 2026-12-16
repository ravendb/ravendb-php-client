<?php

namespace tests\RavenDB\Test\MailingList\_PhilJonesSearchTest;

class User
{
    private ?string $firstName = null;

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }
}
