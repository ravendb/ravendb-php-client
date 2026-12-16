<?php

namespace tests\RavenDB\Test\Bugs\_QueryingOverTagsTest;

class EntityWithTags
{
    private array $tags = [];

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): void
    {
        $this->tags = $tags;
    }
}
