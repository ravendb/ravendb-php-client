<?php

namespace RavenDB\Documents\Indexes\Vector;

use RavenDB\Type\TypedMap;

class VectorOptionsMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(VectorOptions::class);
    }
}
