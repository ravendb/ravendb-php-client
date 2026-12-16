<?php

namespace RavenDB\Documents\Operations\Revisions;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OperationInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class AdoptOrphanedRevisionsOperation implements OperationInterface
{
    private AdoptOrphanedRevisionsOperationParameters $parameters;

    public function __construct(?AdoptOrphanedRevisionsOperationParameters $parameters = null)
    {
        $this->parameters = $parameters ?? new AdoptOrphanedRevisionsOperationParameters();
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new AdoptOrphanedRevisionsCommand($this->parameters);
    }
}
