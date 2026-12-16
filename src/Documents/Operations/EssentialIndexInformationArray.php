<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Type\TypedArray;

class EssentialIndexInformationArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(EssentialIndexInformation::class);
    }
}
