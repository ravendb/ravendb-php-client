<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Type\TypedList;

class CdcSinkSourceForeignKeyList extends TypedList
{
    public function __construct()
    {
        parent::__construct(CdcSinkSourceForeignKey::class);
    }
}
