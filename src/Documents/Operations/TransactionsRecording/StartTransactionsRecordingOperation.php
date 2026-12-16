<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Http\VoidRavenCommand;

class StartTransactionsRecordingOperation implements VoidMaintenanceOperationInterface
{
    private ?string $filePath;

    public function __construct(?string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new StartTransactionsRecordingCommand($this->filePath);
    }
}
