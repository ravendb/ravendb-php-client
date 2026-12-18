<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\TypedList;

class CdcSinkLinkedTableConfigList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkLinkedTableConfig::class);
    }
}
