<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Http\VoidRavenCommand;

class StopTransactionsRecordingOperation implements VoidMaintenanceOperationInterface
{
    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new StopTransactionsRecordingCommand();
    }
}
