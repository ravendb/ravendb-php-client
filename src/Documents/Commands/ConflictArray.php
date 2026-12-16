<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Type\TypedArray;

class ConflictArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(Conflict::class);
    }
}
