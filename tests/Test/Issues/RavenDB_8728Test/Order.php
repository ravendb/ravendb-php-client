<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8728Test;

class Order
{
    private ?string $company = null;
    private ?array $lines = null;

    public function __construct(?string $company = null, ?array $lines = null)
    {
        $this->company = $company;
        $this->lines = $lines;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): void
    {
        $this->company = $company;
    }

    public function getLines(): ?array
    {
        return $this->lines;
    }

    public function setLines(?array $lines): void
    {
        $this->lines = $lines;
    }
}
