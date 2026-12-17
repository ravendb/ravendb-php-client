<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicIndexesWithCollectionsTest;

class BlogTag
{
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
