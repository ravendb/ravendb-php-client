<?php

namespace RavenDB\Documents\Operations\QueueSink;

use RavenDB\Type\TypedList;

class QueueSinkScriptList extends TypedList
{
    public function __construct()
    {
        parent::__construct(QueueSinkScript::class);
    }
}
