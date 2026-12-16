<?php

namespace RavenDB\Documents\Queries;

use RavenDB\Documents\Session\MethodCall;
use RavenDB\Documents\Session\Tokens\MethodsType;

class RavenDocumentQuery
{
    public static function now(?string $offset = null): MethodCall
    {
        return new RavenDocumentQueryTime(MethodsType::now(), $offset);
    }

    public static function today(): MethodCall
    {
        return new RavenDocumentQueryTime(MethodsType::today());
    }
}
