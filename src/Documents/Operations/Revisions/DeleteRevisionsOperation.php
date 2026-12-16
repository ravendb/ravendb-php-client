<?php

namespace RavenDB\Documents\Operations\Revisions;

use DateTimeInterface;
use RavenDB\Documents\Commands\DeleteRevisionsCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class DeleteRevisionsOperation implements MaintenanceOperationInterface
{
    private DeleteRevisionsOperationParameters $parameters;

    /**
     * Pass either $from/$to or $revisionsChangeVectors (the latter with a single document id).
     */
    public function __construct(
        string|array $documentIds,
        bool $removeForceCreatedRevisions = false,
        ?DateTimeInterface $from = null,
        ?DateTimeInterface $to = null,
        ?array $revisionsChangeVectors = null
    ) {
        $parameters = new DeleteRevisionsOperationParameters();
        $parameters->setDocumentIds(is_string($documentIds) ? [$documentIds] : $documentIds);
        $parameters->setRemoveForceCreatedRevisions($removeForceCreatedRevisions);
        $parameters->setFrom($from);
        $parameters->setTo($to);
        $parameters->setRevisionsChangeVectors($revisionsChangeVectors);
        $parameters->validate();

        $this->parameters = $parameters;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new DeleteRevisionsCommand($this->parameters);
    }
}
