<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8741Test;

class Item
{
    private ?array $tags = null;
    private ?array $tags2 = null;
    private float $doubleVal = 0;

    public static function withTags(array $tags): Item
    {
        $item = new Item();
        $item->tags = $tags;
        $item->tags2 = $tags;
        return $item;
    }

    public static function withDoubleVal(float $doubleVal): Item
    {
        $item = new Item();
        $item->doubleVal = $doubleVal;
        return $item;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): void
    {
        $this->tags = $tags;
    }

    public function getTags2(): ?array
    {
        return $this->tags2;
    }

    public function setTags2(?array $tags2): void
    {
        $this->tags2 = $tags2;
    }

    public function getDoubleVal(): float
    {
        return $this->doubleVal;
    }

    public function setDoubleVal(float $doubleVal): void
    {
        $this->doubleVal = $doubleVal;
    }
}
