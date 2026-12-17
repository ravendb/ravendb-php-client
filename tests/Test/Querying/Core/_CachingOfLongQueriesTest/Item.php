<?php

namespace tests\RavenDB\Test\Querying\Core\_CachingOfLongQueriesTest;

class Item
{
    private ?string $val = null;

    public function getVal(): ?string
    {
        return $this->val;
    }

    public function setVal(?string $val): void
    {
        $this->val = $val;
    }
}
