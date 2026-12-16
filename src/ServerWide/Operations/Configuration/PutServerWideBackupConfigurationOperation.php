<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class PutServerWideBackupConfigurationOperation implements ServerOperationInterface
{
    private ServerWideBackupConfiguration $configuration;

    public function __construct(?ServerWideBackupConfiguration $configuration)
    {
        if ($configuration === null) {
            throw new IllegalArgumentException("Configuration cannot be null");
        }

        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new PutServerWideBackupConfigurationCommand($this->configuration);
    }
}
