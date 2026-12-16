<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Http\RavenCommand;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\ServerWide\Operations\ServerOperationInterface;
use RavenDB\Type\StringArray;

class ToggleDatabasesStateOperation implements ServerOperationInterface
{
    private bool $disable = false;
    private ?ToggleDatabasesStateParameters $parameters = null;

    public function __construct(null|string|array|StringArray|ToggleDatabasesStateParameters $databaseNameOrParameters, bool $disable = false)
    {
        if ($databaseNameOrParameters == null) {
            throw new IllegalArgumentException("DatabaseName cannot be null");
        }

        $this->disable = $disable;

        if ($databaseNameOrParameters instanceof ToggleDatabasesStateParameters) {
            if (count($databaseNameOrParameters->getDatabaseNames()) == 0) {
                throw new IllegalArgumentException("DatabaseNames cannot be null or empty");
            }
            $this->parameters = $databaseNameOrParameters;
            return;
        }

        $this->parameters = new ToggleDatabasesStateParameters();
        $this->parameters->setDatabaseNames(is_string($databaseNameOrParameters) ? [ $databaseNameOrParameters ] : $databaseNameOrParameters);
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ToggleDatabaseStateCommand($this->parameters, $this->disable);
    }
}
