<?php

namespace tests\RavenDB\Test\MailingList\_QueryNotAnyTest;

class User
{
    private ?string $id = null;
    private ?array $roles = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getRoles(): ?array
    {
        return $this->roles;
    }

    public function setRoles(?array $roles): void
    {
        $this->roles = $roles;
    }
}
