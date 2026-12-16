<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

class Shop
{
    private ?string $name = null;
    private ?string $chain = null;
    private ?array $branches = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getChain(): ?string
    {
        return $this->chain;
    }

    public function setChain(?string $chain): void
    {
        $this->chain = $chain;
    }

    public function getBranches(): ?array
    {
        return $this->branches;
    }

    public function setBranches(?array $branches): void
    {
        $this->branches = $branches;
    }
}
