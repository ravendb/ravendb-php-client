<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class RemoveServerWideConnectionStringOperation implements ServerOperationInterface
{
    private ConnectionString $connectionString;

    public function __construct(?ConnectionString $connectionString)
    {
        if ($connectionString === null) {
            throw new IllegalArgumentException("ConnectionString cannot be null");
        }
        if ($connectionString->getName() === null || trim($connectionString->getName()) === '') {
            throw new IllegalArgumentException("Connection string name must not be null or empty.");
        }

        $this->connectionString = $connectionString;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new RemoveServerWideConnectionStringCommand($this->connectionString);
    }
}
