<?php

namespace tests\RavenDB\Test\Issues\RavenDB_20673Test;

class User
{
    private ?string $id = null;
    private ?string $name = null;

    public static function create(string $name): User
    {
        $user = new User();
        $user->name = $name;
        return $user;
    }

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
}
