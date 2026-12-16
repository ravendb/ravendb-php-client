<?php

namespace RavenDB\Documents\Operations\Integrations\PostgreSQL;

use RavenDB\ServerWide\Operations\Integrations\PostgreSQL\PostgreSqlConfiguration;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class ConfigurePostgreSqlOperation implements MaintenanceOperationInterface
{
    private ?PostgreSqlConfiguration $configuration = null;

    public function __construct(?PostgreSqlConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ConfigurePostgreSqlCommand($this->configuration);
    }
}
