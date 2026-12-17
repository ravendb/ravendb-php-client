<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

class Order
{
    private ?string $id = null;
    private ?OrderItemList $lines = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getLines(): ?OrderItemList
    {
        return $this->lines;
    }

    public function setLines(?OrderItemList $lines): void
    {
        $this->lines = $lines;
    }
}
