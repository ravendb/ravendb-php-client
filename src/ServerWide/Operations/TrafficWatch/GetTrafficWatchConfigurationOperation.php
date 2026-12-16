<?php

namespace RavenDB\ServerWide\Operations\TrafficWatch;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class GetTrafficWatchConfigurationOperation implements ServerOperationInterface
{
    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetTrafficWatchConfigurationCommand();
    }
}
