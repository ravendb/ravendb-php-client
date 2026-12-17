<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12859Test;

class ClassWithNameAndFax extends ClassWithName
{
    private ?string $fax = null;

    public function getFax(): ?string
    {
        return $this->fax;
    }

    public function setFax(?string $fax): void
    {
        $this->fax = $fax;
    }
}
