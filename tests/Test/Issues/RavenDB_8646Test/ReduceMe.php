<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8646Test;

class ReduceMe
{
    public ?string $tag = null;
    public int $amount = 0;

    public static function create(string $tag, int $amount): self
    {
        $reduceMe = new self();
        $reduceMe->tag = $tag;
        $reduceMe->amount = $amount;
        return $reduceMe;
    }
}
