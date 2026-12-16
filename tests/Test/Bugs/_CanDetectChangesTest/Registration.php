<?php

namespace tests\RavenDB\Test\Bugs\_CanDetectChangesTest;

use DateTimeInterface;

class Registration
{
    private ?string $id = null;
    private ?DateTimeInterface $registeredAt = null;
    private ?string $name = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getRegisteredAt(): ?DateTimeInterface
    {
        return $this->registeredAt;
    }

    public function setRegisteredAt(?DateTimeInterface $registeredAt): void
    {
        $this->registeredAt = $registeredAt;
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
