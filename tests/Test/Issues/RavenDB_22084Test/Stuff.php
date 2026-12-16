<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

class Stuff
{
    private array $parts = [Parts::Engine];

    public function getParts(): array
    {
        return $this->parts;
    }

    public function setParts(array $parts): void
    {
        $this->parts = $parts;
    }
}
