<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Type\TypedList;

class CdcSinkSourceTableList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkSourceTable::class);
    }
}
