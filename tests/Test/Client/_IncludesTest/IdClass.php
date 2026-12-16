<?php

namespace tests\RavenDB\Test\Client\_IncludesTest;

class IdClass
{
    private ?string $userId = null;

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function setUserId(?string $userId): void
    {
        $this->userId = $userId;
    }
}
