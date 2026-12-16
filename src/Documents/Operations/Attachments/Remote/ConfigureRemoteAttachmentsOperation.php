<?php

namespace RavenDB\Documents\Operations\Attachments\Remote;

use RavenDB\Documents\Attachments\RemoteAttachmentsConfiguration;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class ConfigureRemoteAttachmentsOperation implements MaintenanceOperationInterface
{
    private RemoteAttachmentsConfiguration $configuration;

    public function __construct(?RemoteAttachmentsConfiguration $configuration)
    {
        if ($configuration == null) {
            throw new IllegalArgumentException("Configuration cannot be null");
        }

        $configuration->assertConfiguration();
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ConfigureAttachmentsRemoteCommand($this->configuration);
    }
}
