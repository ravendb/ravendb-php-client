<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class GetServerWideExternalReplicationsOperation implements ServerOperationInterface
{
    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetServerWideExternalReplicationsCommand();
    }
}
