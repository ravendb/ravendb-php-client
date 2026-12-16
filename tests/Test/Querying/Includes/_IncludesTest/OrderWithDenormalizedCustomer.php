<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

class OrderWithDenormalizedCustomer
{
    private ?string $id = null;
    private ?DenormalizedCustomer $customer = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCustomer(): ?DenormalizedCustomer
    {
        return $this->customer;
    }

    public function setCustomer(?DenormalizedCustomer $customer): void
    {
        $this->customer = $customer;
    }
}
