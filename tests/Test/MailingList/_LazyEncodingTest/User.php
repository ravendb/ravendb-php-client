<?php

namespace tests\RavenDB\Test\MailingList\_LazyEncodingTest;

class User
{
    private ?string $name = null;
    private ?bool $admin = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAdmin(): ?bool
    {
        return $this->admin;
    }

    public function setAdmin(?bool $admin): void
    {
        $this->admin = $admin;
    }
}
