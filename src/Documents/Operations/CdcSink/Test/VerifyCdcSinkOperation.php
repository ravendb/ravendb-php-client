<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class VerifyCdcSinkOperation implements MaintenanceOperationInterface
{
    private ?CdcTestRequest $request;

    public function __construct(?CdcTestRequest $request)
    {
        $this->request = $request;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new VerifyCdcSinkCommand($this->request);
    }
}
