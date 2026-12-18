<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Type\TypedList;

class PrefixedShardingSettingList extends TypedList
{
    public function __construct()
    {
        parent::__construct(PrefixedShardingSetting::class);
    }
}
