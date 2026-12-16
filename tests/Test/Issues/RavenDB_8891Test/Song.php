<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8891Test;

class Song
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
