<?php

namespace tests\RavenDB\Test\Bugs\_QueryingDateTimeTest;

use DateTimeInterface;

class Foo
{
    private ?string $id = null;
    private ?DateTimeInterface $utcTime = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getUtcTime(): ?DateTimeInterface
    {
        return $this->utcTime;
    }

    public function setUtcTime(?DateTimeInterface $utcTime): void
    {
        $this->utcTime = $utcTime;
    }
}
