<?php

namespace RavenDB\Documents\Operations\Revisions;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OperationInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class EnforceRevisionsConfigurationOperation implements OperationInterface
{
    private EnforceRevisionsConfigurationOperationParameters $parameters;

    public function __construct(?EnforceRevisionsConfigurationOperationParameters $parameters = null)
    {
        $this->parameters = $parameters ?? new EnforceRevisionsConfigurationOperationParameters();
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new EnforceRevisionsConfigurationCommand($this->parameters);
    }
}
