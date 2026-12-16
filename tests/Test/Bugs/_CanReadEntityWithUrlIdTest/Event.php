<?php

namespace tests\RavenDB\Test\Bugs\_CanReadEntityWithUrlIdTest;

class Event
{
    private ?string $id = null;
    private ?string $tag = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTag(): ?string
    {
        return $this->tag;
    }

    public function setTag(?string $tag): void
    {
        $this->tag = $tag;
    }
}
