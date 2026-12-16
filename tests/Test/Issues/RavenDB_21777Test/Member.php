<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21777Test;

class Member
{
    private ?string $userId = null;
    private int $value = 0;
    private ?string $role = null;

    public static function create(string $userId, string $role, int $value): Member
    {
        $member = new Member();
        $member->userId = $userId;
        $member->role = $role;
        $member->value = $value;
        return $member;
    }

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function setUserId(?string $userId): void
    {
        $this->userId = $userId;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
    {
        $this->value = $value;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }
}
