<?php

namespace tests\RavenDB\Test\Querying\Core\Entities;

class Contact
{
    private ?string $id = null;
    private ?string $firstName = null;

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
}
