<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RequestExecutor;

class OperationWithResult extends Operation
{
    private mixed $result;

    public function __construct(
        RequestExecutor $requestExecutor,
        DocumentConventions $conventions,
        mixed $result,
        int $id,
        ?string $nodeTag = null
    )
    {
        parent::__construct($requestExecutor, $conventions, $id, $nodeTag);
        $this->result = $result;
    }

    public function getResult(): mixed
    {
        return $this->result;
    }
}
