<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\TypedArray;

class NodeIdArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(NodeId::class);
    }
}
