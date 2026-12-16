<?php

namespace RavenDB\Documents\Operations\Revisions;

use RavenDB\Documents\Commands\RevertRevisionsByIdCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class RevertRevisionsByIdOperation implements OperationInterface
{
    private array $idToChangeVector;

    /**
     * Usage:
     *   - new RevertRevisionsByIdOperation(['users/1' => $changeVector, ...]);
     *   - new RevertRevisionsByIdOperation('users/1', $changeVector);
     */
    public function __construct(string|array $idOrIdToChangeVector, ?string $changeVector = null)
    {
        if (is_array($idOrIdToChangeVector)) {
            if (empty($idOrIdToChangeVector)) {
                throw new IllegalArgumentException("idToChangeVector must contain at least one item.");
            }
            $this->idToChangeVector = $idOrIdToChangeVector;
            return;
        }

        if (empty($idOrIdToChangeVector)) {
            throw new IllegalArgumentException("id cannot be null or empty.");
        }

        if (empty($changeVector)) {
            throw new IllegalArgumentException("cv cannot be null or empty.");
        }

        $this->idToChangeVector = [$idOrIdToChangeVector => $changeVector];
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new RevertRevisionsByIdCommand($this->idToChangeVector);
    }
}
