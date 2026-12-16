<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\Backups\RestoreBackupConfigurationBase;
use RavenDB\Http\RavenCommand;

class RestoreBackupOperation implements ServerOperationInterface
{
    private ?RestoreBackupConfigurationBase $restoreConfiguration;
    private ?string $nodeTag;

    public function __construct(?RestoreBackupConfigurationBase $restoreConfiguration, ?string $nodeTag = null)
    {
        $this->restoreConfiguration = $restoreConfiguration;
        $this->nodeTag = $nodeTag;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new RestoreBackupCommand($this->restoreConfiguration, $this->nodeTag);
    }
}
