<?php

namespace tests\RavenDB\Test\Client\Queries\_QueryValueConverterTest;

class Task
{
    private ?string $id = null;
    private int $seconds = 0;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getSeconds(): int
    {
        return $this->seconds;
    }

    public function setSeconds(int $seconds): void
    {
        $this->seconds = $seconds;
    }
}
