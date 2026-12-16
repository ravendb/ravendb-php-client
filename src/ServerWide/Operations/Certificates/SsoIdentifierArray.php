<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Type\TypedArray;

class SsoIdentifierArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(SsoIdentifier::class);
    }
}
