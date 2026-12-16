<?php

namespace RavenDB\Documents\Operations\Attachments\Remote;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetRemoteAttachmentsConfigurationOperation implements MaintenanceOperationInterface
{
    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetRemoteAttachmentsConfigurationCommand();
    }
}
