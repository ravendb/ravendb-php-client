<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21998Test;

use DateTime;

class Question
{
    private ?string $id = null;
    private ?string $community = null;
    private ?DateTime $createdAt = null;
    private ?int $someValue = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCommunity(): ?string
    {
        return $this->community;
    }

    public function setCommunity(?string $community): void
    {
        $this->community = $community;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getSomeValue(): ?int
    {
        return $this->someValue;
    }

    public function setSomeValue(?int $someValue): void
    {
        $this->someValue = $someValue;
    }
}
