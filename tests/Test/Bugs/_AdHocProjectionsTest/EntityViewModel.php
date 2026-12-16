<?php

namespace tests\RavenDB\Test\Bugs\_AdHocProjectionsTest;

class EntityViewModel
{
    private ?string $id = null;
    private ?string $categoryTitle = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCategoryTitle(): ?string
    {
        return $this->categoryTitle;
    }

    public function setCategoryTitle(?string $categoryTitle): void
    {
        $this->categoryTitle = $categoryTitle;
    }
}
