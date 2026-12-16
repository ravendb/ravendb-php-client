<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6305Test;

class User
{
    private ?FullName $fullName = null;

    public function getFullName(): ?FullName
    {
        return $this->fullName;
    }

    public function setFullName(?FullName $fullName): void
    {
        $this->fullName = $fullName;
    }
}
