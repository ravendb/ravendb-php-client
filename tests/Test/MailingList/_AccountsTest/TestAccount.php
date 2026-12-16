<?php

namespace tests\RavenDB\Test\MailingList\_AccountsTest;

class TestAccount
{
    private ?string $name = null;
    private ?string $accountNumber = null;
    private ?array $types = [];

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAccountNumber(): ?string
    {
        return $this->accountNumber;
    }

    public function setAccountNumber(?string $accountNumber): void
    {
        $this->accountNumber = $accountNumber;
    }

    public function getTypes(): ?array
    {
        return $this->types;
    }

    public function setTypes(?array $types): void
    {
        $this->types = $types;
    }
}
