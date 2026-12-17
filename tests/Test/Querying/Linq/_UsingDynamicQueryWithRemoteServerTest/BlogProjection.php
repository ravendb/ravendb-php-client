<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingDynamicQueryWithRemoteServerTest;

class BlogProjection
{
    private ?string $category = null;
    private ?string $title = null;

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }
}
