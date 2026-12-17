<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12859Test;

class ClassWithNameAndExtraField extends ClassWithName
{
    private ?string $extraField = null;

    public function getExtraField(): ?string
    {
        return $this->extraField;
    }

    public function setExtraField(?string $extraField): void
    {
        $this->extraField = $extraField;
    }
}
