<?php

namespace tests\RavenDB\Test\MailingList\_Asger2Test;

class Root
{
    private ?string $id = null;
    private ?UserReference $user = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getUser(): ?UserReference
    {
        return $this->user;
    }

    public function setUser(?UserReference $user): void
    {
        $this->user = $user;
    }
}
