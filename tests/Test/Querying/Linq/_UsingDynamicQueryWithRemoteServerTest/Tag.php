<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingDynamicQueryWithRemoteServerTest;

class Tag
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
