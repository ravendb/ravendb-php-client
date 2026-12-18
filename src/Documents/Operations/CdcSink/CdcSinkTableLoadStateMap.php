<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\TypedMap;

class CdcSinkTableLoadStateMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(CdcSinkTableLoadState::class);
    }
}
