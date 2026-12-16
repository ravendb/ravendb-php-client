<?php

namespace tests\RavenDB\Test\Bugs\_CustomizingIndexQueryTest;

class Shipment
{
    private ?string $id = null;
    private ?string $userId = null;
    private ?Address $destination = null;
    private array $items = [];

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function setUserId(?string $userId): void
    {
        $this->userId = $userId;
    }

    public function getDestination(): ?Address
    {
        return $this->destination;
    }

    public function setDestination(?Address $destination): void
    {
        $this->destination = $destination;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
    }
}
