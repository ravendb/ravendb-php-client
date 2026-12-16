<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\ConnectionStringType;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class GetServerWideConnectionStringsOperation implements ServerOperationInterface
{
    private ?string $connectionStringName;
    private ConnectionStringType $type;

    public function __construct(?string $connectionStringName = null, ?ConnectionStringType $type = null)
    {
        if ($connectionStringName !== null && trim($connectionStringName) === '') {
            throw new IllegalArgumentException("Connection string name must not be null or empty.");
        }

        $this->connectionStringName = $connectionStringName;
        $this->type = $type ?? ConnectionStringType::none();
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetServerWideConnectionStringsCommand($this->connectionStringName, $this->type);
    }
}
