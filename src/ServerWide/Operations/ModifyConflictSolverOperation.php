<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\ScriptResolverArray;
use RavenDB\Utils\StringUtils;

class ModifyConflictSolverOperation implements ServerOperationInterface
{
    private string $database;
    private ?ScriptResolverArray $collectionByScript;
    private bool $resolveToLatest;

    public function __construct(?string $database, ?ScriptResolverArray $collectionByScript = null, bool $resolveToLatest = false)
    {
        if (StringUtils::isBlank($database)) {
            throw new IllegalArgumentException("Database cannot be null");
        }

        $this->database = $database;
        $this->collectionByScript = $collectionByScript;
        $this->resolveToLatest = $resolveToLatest;
    }

    public function getCollectionByScript(): ?ScriptResolverArray
    {
        return $this->collectionByScript;
    }

    public function setCollectionByScript(?ScriptResolverArray $collectionByScript): void
    {
        $this->collectionByScript = $collectionByScript;
    }

    public function isResolveToLatest(): bool
    {
        return $this->resolveToLatest;
    }

    public function setResolveToLatest(bool $resolveToLatest): void
    {
        $this->resolveToLatest = $resolveToLatest;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ModifyConflictSolverCommand($conventions, $this->database, $this);
    }
}
