<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17418Test;

class Label
{
    public ?string $name = null;
    public ?string $labelId = null;

    public function __construct(?string $name = null, ?string $labelId = null)
    {
        $this->name = $name;
        $this->labelId = $labelId;
    }
}
