<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class RemoveConnectionStringOperation implements MaintenanceOperationInterface
{
    private ?ConnectionString $connectionString;

    public function __construct(?ConnectionString $connectionString)
    {
        $this->connectionString = $connectionString;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new RemoveConnectionStringCommand($this->connectionString);
    }
}
