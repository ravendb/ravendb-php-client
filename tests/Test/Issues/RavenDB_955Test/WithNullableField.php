<?php

namespace tests\RavenDB\Test\Issues\RavenDB_955Test;

class WithNullableField
{
    private ?int $theNullableField = null;

    public function getTheNullableField(): ?int
    {
        return $this->theNullableField;
    }

    public function setTheNullableField(?int $theNullableField): void
    {
        $this->theNullableField = $theNullableField;
    }
}
