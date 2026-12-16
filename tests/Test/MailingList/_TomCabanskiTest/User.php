<?php

namespace tests\RavenDB\Test\MailingList\_TomCabanskiTest;

class User
{
    private ?bool $isActive = null;
    private ?string $bookVendor = null;

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function getBookVendor(): ?string
    {
        return $this->bookVendor;
    }

    public function setBookVendor(?string $bookVendor): void
    {
        $this->bookVendor = $bookVendor;
    }
}
