<?php

namespace tests\RavenDB\Test\MailingList\_SubObjectPropertyTest;

class SiteModel
{
    private ?string $id = null;
    private ?AdminData $admin = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getAdmin(): ?AdminData
    {
        return $this->admin;
    }

    public function setAdmin(?AdminData $admin): void
    {
        $this->admin = $admin;
    }
}
