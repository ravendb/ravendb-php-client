<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17574Test;

class FreightAndCompany
{
    private float $freight = 0;
    private ?string $company = null;

    public function getFreight(): float
    {
        return $this->freight;
    }

    public function setFreight(float $freight): void
    {
        $this->freight = $freight;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): void
    {
        $this->company = $company;
    }
}
