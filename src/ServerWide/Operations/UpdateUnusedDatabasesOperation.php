<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\StringSet;
use RavenDB\Utils\StringUtils;

class UpdateUnusedDatabasesOperation implements VoidServerOperationInterface
{
    private string $database;
    private array $unusedDatabaseIds;
    private bool $validate;

    public function __construct(?string $database, StringSet|array|null $unusedDatabaseIds, bool $validate = false)
    {
        if (StringUtils::isEmpty($database)) {
            throw new IllegalArgumentException("Database cannot be null or empty");
        }

        $ids = $unusedDatabaseIds instanceof StringSet ? $unusedDatabaseIds->getArrayCopy() : ($unusedDatabaseIds ?? []);

        $this->database = $database;
        $this->unusedDatabaseIds = array_values(array_unique($ids));
        $this->validate = $validate;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new UpdateUnusedDatabasesCommand($this->database, $this->unusedDatabaseIds, $this->validate);
    }
}
