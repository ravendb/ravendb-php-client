<?php

namespace tests\RavenDB\Test\MailingList\_SpokeyTest;

class Employee
{
    private ?string $id = null;
    private ?string $firstName = null;
    private ?array $zipCodes = null;
    private ?array $zipCodes2 = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getZipCodes(): ?array
    {
        return $this->zipCodes;
    }

    public function setZipCodes(?array $zipCodes): void
    {
        $this->zipCodes = $zipCodes;
    }

    public function getZipCodes2(): ?array
    {
        return $this->zipCodes2;
    }

    public function setZipCodes2(?array $zipCodes2): void
    {
        $this->zipCodes2 = $zipCodes2;
    }
}
