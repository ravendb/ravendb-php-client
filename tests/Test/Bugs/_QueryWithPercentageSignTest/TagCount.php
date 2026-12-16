<?php

namespace tests\RavenDB\Test\Bugs\_QueryWithPercentageSignTest;

class TagCount
{
    private ?string $name = null;
    private ?string $userId = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function setUserId(?string $userId): void
    {
        $this->userId = $userId;
    }
}
