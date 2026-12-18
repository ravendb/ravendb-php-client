<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\TypedList;

class CdcSinkTableConfigList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkTableConfig::class);
    }
}
