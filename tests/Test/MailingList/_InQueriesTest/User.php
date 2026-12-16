<?php

namespace tests\RavenDB\Test\MailingList\_InQueriesTest;

class User
{
    private ?string $country = null;

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }
}
