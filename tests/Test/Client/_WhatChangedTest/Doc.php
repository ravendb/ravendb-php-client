<?php

namespace tests\RavenDB\Test\Client\_WhatChangedTest;

class Doc
{
    private array $someGuids = [];

    public function getSomeGuids(): array
    {
        return $this->someGuids;
    }

    public function setSomeGuids(array $someGuids): void
    {
        $this->someGuids = $someGuids;
    }

    public function addSomeGuid(string $guid): void
    {
        $this->someGuids[] = $guid;
    }
}
