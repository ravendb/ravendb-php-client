<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Type\TypedSet;

class DatabaseRecordItemTypeSet extends TypedSet
{
    public function __construct()
    {
        parent::__construct(DatabaseRecordItemType::class);
    }
}
