<?php

namespace tests\RavenDB\Test\Bugs\_AdHocProjectionsTest;

class Category
{
    private ?string $title = null;

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }
}
