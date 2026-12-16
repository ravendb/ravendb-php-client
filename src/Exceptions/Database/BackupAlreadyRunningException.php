<?php

namespace RavenDB\Exceptions\Database;

use RavenDB\Exceptions\RavenException;

class BackupAlreadyRunningException extends RavenException
{
    private ?int $operationId = null;
    private ?string $nodeTag = null;

    public function getOperationId(): ?int
    {
        return $this->operationId;
    }

    public function setOperationId(?int $operationId): void
    {
        $this->operationId = $operationId;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }
}
