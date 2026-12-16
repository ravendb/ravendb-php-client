<?php

namespace tests\RavenDB\Test\Client\_WhatChangedTest;

class TestObject
{
    private ?string $id = null;
    private ?string $a = null;
    private ?string $b = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getA(): ?string
    {
        return $this->a;
    }

    public function setA(?string $a): void
    {
        $this->a = $a;
    }

    public function getB(): ?string
    {
        return $this->b;
    }

    public function setB(?string $b): void
    {
        $this->b = $b;
    }
}
