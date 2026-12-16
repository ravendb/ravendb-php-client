<?php

namespace RavenDB\Documents\Operations\Indexes;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetIndexPerformanceStatisticsOperation implements MaintenanceOperationInterface
{
    private ?array $indexNames;

    public function __construct(?array $indexNames = null)
    {
        $this->indexNames = $indexNames;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetIndexPerformanceStatisticsCommand($this->indexNames);
    }
}
