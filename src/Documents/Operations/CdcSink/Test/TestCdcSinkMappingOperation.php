<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class TestCdcSinkMappingOperation implements MaintenanceOperationInterface
{
    private ?TestCdcSinkMappingRequest $request;

    public function __construct(?TestCdcSinkMappingRequest $request)
    {
        $this->request = $request;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new TestCdcSinkMappingCommand($this->request);
    }
}
