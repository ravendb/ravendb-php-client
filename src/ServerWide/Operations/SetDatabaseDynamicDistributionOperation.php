<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\StringUtils;

class SetDatabaseDynamicDistributionOperation implements VoidServerOperationInterface
{
    private string $databaseName;
    private bool $allowDynamicDistribution;

    public function __construct(?string $databaseName, bool $allowDynamicDistribution)
    {
        if (StringUtils::isEmpty($databaseName)) {
            throw new IllegalArgumentException("DatabaseName should not be null or empty");
        }

        $this->databaseName = $databaseName;
        $this->allowDynamicDistribution = $allowDynamicDistribution;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new SetDatabaseDynamicDistributionCommand($this->databaseName, $this->allowDynamicDistribution);
    }
}
