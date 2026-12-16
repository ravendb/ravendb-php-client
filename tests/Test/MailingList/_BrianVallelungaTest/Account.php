<?php

namespace tests\RavenDB\Test\MailingList\_BrianVallelungaTest;

class Account
{
    private ?string $id = null;
    private ?Profile $profile = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getProfile(): ?Profile
    {
        return $this->profile;
    }

    public function setProfile(?Profile $profile): void
    {
        $this->profile = $profile;
    }
}
