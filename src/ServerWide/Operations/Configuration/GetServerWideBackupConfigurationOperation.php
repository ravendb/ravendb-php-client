<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class GetServerWideBackupConfigurationOperation implements ServerOperationInterface
{
    private string $name;

    public function __construct(?string $name)
    {
        if ($name === null) {
            throw new IllegalArgumentException("Name cannot be null");
        }

        $this->name = $name;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetServerWideBackupConfigurationCommand($this->name);
    }
}
