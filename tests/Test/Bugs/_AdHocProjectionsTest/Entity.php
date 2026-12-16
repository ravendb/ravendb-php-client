<?php

namespace tests\RavenDB\Test\Bugs\_AdHocProjectionsTest;

class Entity
{
    private ?string $id = null;
    private ?Category $category = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): void
    {
        $this->category = $category;
    }
}
