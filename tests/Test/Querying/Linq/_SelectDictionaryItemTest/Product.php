<?php

namespace tests\RavenDB\Test\Querying\Linq\_SelectDictionaryItemTest;

class Product
{
    private ?string $id = null;
    private ?array $properties = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getProperties(): ?array
    {
        return $this->properties;
    }

    public function setProperties(?array $properties): void
    {
        $this->properties = $properties;
    }
}
