<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingDynamicQueryWithRemoteServerTest;

class Blog
{
    private ?string $title = null;
    private ?TagList $tags = null;
    private ?int $sortWeight = null;
    private ?string $category = null;

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getTags(): ?TagList
    {
        return $this->tags;
    }

    public function setTags(?TagList $tags): void
    {
        $this->tags = $tags;
    }

    public function getSortWeight(): ?int
    {
        return $this->sortWeight;
    }

    public function setSortWeight(?int $sortWeight): void
    {
        $this->sortWeight = $sortWeight;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }
}
