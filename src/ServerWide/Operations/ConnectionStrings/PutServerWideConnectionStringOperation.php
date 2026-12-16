<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class PutServerWideConnectionStringOperation implements ServerOperationInterface
{
    private ServerWideConnectionString $connectionString;

    public function __construct(?ServerWideConnectionString $connectionString)
    {
        if ($connectionString === null) {
            throw new IllegalArgumentException("ConnectionString cannot be null");
        }
        if ($connectionString->getConnectionString() === null) {
            throw new IllegalArgumentException("ConnectionString must not be null.");
        }

        $this->connectionString = $connectionString;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new PutServerWideConnectionStringCommand($this->connectionString);
    }
}
