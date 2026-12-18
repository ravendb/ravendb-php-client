<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\TypedList;

class CdcColumnMappingList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcColumnMapping::class);
    }
}
