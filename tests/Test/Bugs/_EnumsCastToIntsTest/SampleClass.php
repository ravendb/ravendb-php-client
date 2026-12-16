<?php

namespace tests\RavenDB\Test\Bugs\_EnumsCastToIntsTest;

class SampleClass
{
    private ?string $to = null;
    private ?int $kind = null;

    public function getTo(): ?string
    {
        return $this->to;
    }

    public function setTo(?string $to): void
    {
        $this->to = $to;
    }

    public function getKind(): ?int
    {
        return $this->kind;
    }

    public function setKind(?int $kind): void
    {
        $this->kind = $kind;
    }
}
