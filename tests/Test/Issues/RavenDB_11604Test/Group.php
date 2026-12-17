<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11604Test;

class Group
{
    private ?string $order = null;

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function setOrder(?string $order): void
    {
        $this->order = $order;
    }
}
