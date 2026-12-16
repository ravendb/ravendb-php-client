<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13975Test;

class Entity
{
    private ?string $chars = null;

    public function getChars(): ?string
    {
        return $this->chars;
    }

    public function setChars(?string $chars): void
    {
        $this->chars = $chars;
    }
}
