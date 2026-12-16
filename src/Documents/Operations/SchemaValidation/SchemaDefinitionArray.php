<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Type\TypedArray;

class SchemaDefinitionArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(SchemaDefinition::class);
    }
}
