<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\ServerWide\DatabaseRecord;

class UpdateDatabaseOperation implements ServerOperationInterface
{
    private DatabaseRecord $databaseRecord;
    private int $etag;
    private int $replicationFactor;

    public function __construct(?DatabaseRecord $databaseRecord, int $etag, ?int $replicationFactor = null)
    {
        if ($databaseRecord == null) {
            throw new IllegalArgumentException("DatabaseRecord cannot be null");
        }

        if ($replicationFactor === null) {
            $replicationFactor = $databaseRecord->getTopology()?->getReplicationFactor() ?? 0;
            if ($replicationFactor <= 0) {
                throw new IllegalArgumentException("DatabaseRecord.Topology.ReplicationFactor is missing.");
            }
        } elseif ($replicationFactor <= 0) {
            throw new IllegalArgumentException("ReplicationFactor must be positive");
        }

        $this->databaseRecord = $databaseRecord;
        $this->etag = $etag;
        $this->replicationFactor = $replicationFactor;
    }

    public function getCommand(DocumentConventions $conventions): CreateDatabaseCommand
    {
        return new CreateDatabaseCommand($conventions, $this->databaseRecord, $this->replicationFactor, $this->etag);
    }
}
