<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicIndexesWithCollectionsTest;

class Blog
{
    private ?string $title = null;
    private ?string $category = null;
    private ?BlogTagList $tags = null;

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function getTags(): ?BlogTagList
    {
        return $this->tags;
    }

    public function setTags(?BlogTagList $tags): void
    {
        $this->tags = $tags;
    }
}
