<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8891Test;

class Album
{
    private array $tags3D = [];
    private array $tags4D = [];

    public function getTags3D(): array
    {
        return $this->tags3D;
    }

    public function setTags3D(array $tags3D): void
    {
        $this->tags3D = $tags3D;
    }

    public function getTags4D(): array
    {
        return $this->tags4D;
    }

    public function setTags4D(array $tags4D): void
    {
        $this->tags4D = $tags4D;
    }
}
