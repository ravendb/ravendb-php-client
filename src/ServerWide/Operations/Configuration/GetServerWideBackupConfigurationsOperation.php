<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class GetServerWideBackupConfigurationsOperation implements ServerOperationInterface
{
    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetServerWideBackupConfigurationsCommand();
    }
}
