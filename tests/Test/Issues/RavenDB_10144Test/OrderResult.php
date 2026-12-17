<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10144Test;

class OrderResult
{
    private ?Order $order = null;
    private ?Company $company = null;

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(?Order $order): void
    {
        $this->order = $order;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): void
    {
        $this->company = $company;
    }
}
