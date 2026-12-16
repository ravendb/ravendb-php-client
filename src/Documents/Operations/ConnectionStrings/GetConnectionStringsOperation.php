<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\ConnectionStringType;

class GetConnectionStringsOperation implements MaintenanceOperationInterface
{
    private ?string $connectionStringName;
    private ?ConnectionStringType $type;

    public function __construct(?string $connectionStringName = null, ?ConnectionStringType $type = null)
    {
        $this->connectionStringName = $connectionStringName;
        $this->type = $type;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetConnectionStringCommand($this->connectionStringName, $this->type);
    }
}
