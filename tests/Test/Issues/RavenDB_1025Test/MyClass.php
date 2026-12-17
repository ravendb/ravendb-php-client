<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1025Test;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MyClass
{
    private int $index = 0;
    #[SerializedName("S")]
    private ?array $statistics = null;

    public function getIndex(): int
    {
        return $this->index;
    }

    public function setIndex(int $index): void
    {
        $this->index = $index;
    }

    public function getStatistics(): ?array
    {
        return $this->statistics;
    }

    public function setStatistics(?array $statistics): void
    {
        $this->statistics = $statistics;
    }
}
