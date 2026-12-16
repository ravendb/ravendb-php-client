<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2877Test;

class Person
{
    public ?string $name = null;
    /** @var string[] */
    public array $offices = [];
}
