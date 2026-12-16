<?php

namespace RavenDB\ServerWide\Operations\TrafficWatch;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\ServerWide\Operations\VoidServerOperationInterface;

class PutTrafficWatchConfigurationOperation implements VoidServerOperationInterface
{
    private PutTrafficWatchConfigurationParameters $parameters;

    public function __construct(?PutTrafficWatchConfigurationParameters $parameters)
    {
        if ($parameters == null) {
            throw new IllegalArgumentException('Parameters cannot be null');
        }

        $this->parameters = $parameters;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new SetTrafficWatchConfigurationCommand($this->parameters);
    }
}
