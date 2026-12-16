<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

class Referral
{
    private ?string $customerId = null;

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): void
    {
        $this->customerId = $customerId;
    }
}
