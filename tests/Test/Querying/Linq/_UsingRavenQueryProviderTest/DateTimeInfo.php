<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use DateTimeInterface;

class DateTimeInfo
{
    private ?string $id = null;
    private ?DateTimeInterface $timeOfDay = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTimeOfDay(): ?DateTimeInterface
    {
        return $this->timeOfDay;
    }

    public function setTimeOfDay(?DateTimeInterface $timeOfDay): void
    {
        $this->timeOfDay = $timeOfDay;
    }
}
