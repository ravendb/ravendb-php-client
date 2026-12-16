<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26183Test;

use DateTimeInterface;

class Employee
{
    private ?string $id = null;
    private ?DateTimeInterface $hiredAt = null;

    public function __construct(?DateTimeInterface $hiredAt = null)
    {
        $this->hiredAt = $hiredAt;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getHiredAt(): ?DateTimeInterface
    {
        return $this->hiredAt;
    }

    public function setHiredAt(?DateTimeInterface $hiredAt): void
    {
        $this->hiredAt = $hiredAt;
    }
}
