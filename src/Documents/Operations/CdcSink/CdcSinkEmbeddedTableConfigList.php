<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\TypedList;

class CdcSinkEmbeddedTableConfigList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkEmbeddedTableConfig::class);
    }
}
