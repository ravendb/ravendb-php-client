<?php

namespace tests\RavenDB\Test\MailingList\_JorreTest;

class Boat
{
    private ?float $weight = null;

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function setWeight(?float $weight): void
    {
        $this->weight = $weight;
    }
}
