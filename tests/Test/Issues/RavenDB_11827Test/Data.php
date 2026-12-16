<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11827Test;

class Data
{
    private ?string $value = null;

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }
}
