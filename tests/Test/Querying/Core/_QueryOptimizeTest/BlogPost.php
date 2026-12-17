<?php

namespace tests\RavenDB\Test\Querying\Core\_QueryOptimizeTest;

class BlogPost
{
    private ?array $tags = null;

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): void
    {
        $this->tags = $tags;
    }
}
