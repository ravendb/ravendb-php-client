<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Type\TypedList;

class CdcSinkSourceColumnList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkSourceColumn::class);
    }
}
