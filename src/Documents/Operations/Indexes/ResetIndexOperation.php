<?php

namespace RavenDB\Documents\Operations\Indexes;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Indexes\IndexResetMode;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;

class ResetIndexOperation implements VoidMaintenanceOperationInterface
{
    private ?string $indexName = null;
    private ?IndexResetMode $indexResetMode = null;

    public function __construct(?string $indexName, ?IndexResetMode $indexResetMode = null)
    {
        if ($indexName == null) {
            throw new IllegalArgumentException("Index name cannot be null");
        }

        $this->indexName = $indexName;
        $this->indexResetMode = $indexResetMode;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new ResetIndexCommand($this->indexName, $this->indexResetMode);
    }
}
