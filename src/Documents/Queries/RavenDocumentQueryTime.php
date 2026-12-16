<?php

namespace RavenDB\Documents\Queries;

use RavenDB\Documents\Session\MethodCall;
use RavenDB\Documents\Session\Tokens\MethodsType;

class RavenDocumentQueryTime extends MethodCall
{
    private MethodsType $methodType;

    public function __construct(MethodsType $methodType, ?string $offset = null)
    {
        $this->methodType = $methodType;
        $this->args = $offset === null ? [] : [$offset];
    }

    public function getMethodType(): MethodsType
    {
        return $this->methodType;
    }
}
