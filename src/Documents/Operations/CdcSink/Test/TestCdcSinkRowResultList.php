<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Type\TypedList;

class TestCdcSinkRowResultList extends TypedList
{
    public function __construct()
    {
        parent::__construct(TestCdcSinkRowResult::class);
    }
}
