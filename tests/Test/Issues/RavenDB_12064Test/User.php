<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12064Test;

class User
{
    private ?string $id = null;
    private ?string $name = null;
    private ?User $friend = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getFriend(): ?User
    {
        return $this->friend;
    }

    public function setFriend(?User $friend): void
    {
        $this->friend = $friend;
    }
}
