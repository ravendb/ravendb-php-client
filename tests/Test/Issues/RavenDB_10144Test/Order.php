<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10144Test;

class Order
{
    private ?string $company = null;
    private ?Address $shipTo = null;

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): void
    {
        $this->company = $company;
    }

    public function getShipTo(): ?Address
    {
        return $this->shipTo;
    }

    public function setShipTo(?Address $shipTo): void
    {
        $this->shipTo = $shipTo;
    }
}
