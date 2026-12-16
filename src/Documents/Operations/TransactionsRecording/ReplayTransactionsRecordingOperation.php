<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class ReplayTransactionsRecordingOperation implements MaintenanceOperationInterface
{
    /** @var resource */
    private $replayStream;
    private int $operationId;

    /**
     * @param resource $replayStream
     */
    public function __construct($replayStream, int $operationId)
    {
        if (ftell($replayStream) !== 0) {
            throw new IllegalArgumentException("For replay transactions recording the stream position must to be set to zero");
        }

        $this->replayStream = $replayStream;
        $this->operationId = $operationId;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ReplayTransactionsRecordingCommand($this->replayStream, $this->operationId);
    }
}
