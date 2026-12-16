<?php

namespace tests\RavenDB\Test\Querying\Lazy\_LazyQueriesTest;

class UserName
{
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
