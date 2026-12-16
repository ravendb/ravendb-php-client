<?php

namespace tests\RavenDB\Test\MailingList\_AaronStTest;

class MKSession
{
    private ?string $id = null;
    private ?TesterInfo $user = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getUser(): ?TesterInfo
    {
        return $this->user;
    }

    public function setUser(?TesterInfo $user): void
    {
        $this->user = $user;
    }
}
