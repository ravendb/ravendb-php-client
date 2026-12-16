<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16078Test;

class Item
{
    public ?string $id = null;
    public int $order = 0;
    public ?string $ref = null;

    public static function create(?string $id, int $order, string $ref): self
    {
        $item = new self();
        $item->id = $id;
        $item->order = $order;
        $item->ref = $ref;
        return $item;
    }
}
