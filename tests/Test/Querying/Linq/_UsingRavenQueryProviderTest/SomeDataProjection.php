<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

class SomeDataProjection
{
    private float|string|null $cost = null;

    public function getCost(): float|string|null
    {
        return $this->cost;
    }

    public function setCost(float|string|null $cost): void
    {
        $this->cost = $cost;
    }
}
