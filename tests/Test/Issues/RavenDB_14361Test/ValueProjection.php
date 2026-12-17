<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14361Test;

class ValueProjection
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
