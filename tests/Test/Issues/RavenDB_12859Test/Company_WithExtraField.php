<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12859Test;

class Company_WithExtraField extends Company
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
