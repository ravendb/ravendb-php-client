<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2854Test;

class Dog
{
    private bool $cute = false;

    public function isCute(): bool
    {
        return $this->cute;
    }

    public function setCute(bool $cute): void
    {
        $this->cute = $cute;
    }
}
