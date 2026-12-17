<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19482Test;

class MyUser
{
    private ?string $name = null;
    private ?string $order = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function setOrder(?string $order): void
    {
        $this->order = $order;
    }
}
