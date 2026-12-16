<?php

namespace tests\RavenDB\Test\MailingList\_PhilJonesProjectionsTest;

class Offer
{
    private ?string $id = null;
    private ?string $tripId = null;
    private ?string $name = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTripId(): ?string
    {
        return $this->tripId;
    }

    public function setTripId(?string $tripId): void
    {
        $this->tripId = $tripId;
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
