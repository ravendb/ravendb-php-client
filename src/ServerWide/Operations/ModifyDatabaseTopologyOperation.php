<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\Utils\StringUtils;

class ModifyDatabaseTopologyOperation implements ServerOperationInterface
{
    private string $databaseName;
    private DatabaseTopology $databaseTopology;

    public function __construct(?string $databaseName, ?DatabaseTopology $databaseTopology)
    {
        if ($databaseTopology == null) {
            throw new IllegalArgumentException("DatabaseTopology cannot be null");
        }
        if (StringUtils::isBlank($databaseName)) {
            throw new IllegalArgumentException("DatabaseName cannot be null");
        }

        $this->databaseName = $databaseName;
        $this->databaseTopology = $databaseTopology;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ModifyDatabaseTopologyCommand($conventions, $this->databaseName, $this->databaseTopology);
    }
}
