<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12064Test;

class UsersIndex2Result
{
    private ?string $name = null;
    private ?User $friend = null;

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
