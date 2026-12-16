<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetReplicationHubAccessOperation implements MaintenanceOperationInterface
{
    private ?string $hubName;
    private int $start;
    private int $pageSize;

    public function __construct(?string $hubName, int $start = 0, int $pageSize = 25)
    {
        $this->hubName = $hubName;
        $this->start = $start;
        $this->pageSize = $pageSize;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetReplicationHubAccessCommand($this->hubName, $this->start, $this->pageSize);
    }
}
