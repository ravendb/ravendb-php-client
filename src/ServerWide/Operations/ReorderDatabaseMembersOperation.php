<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\StringList;

class ReorderDatabaseMembersOperation implements VoidServerOperationInterface
{
    private ?string $database;
    private ReorderDatabaseMembersOperationParameters $parameters;

    public function __construct(?string $database, StringList|array|null $order, bool $fixedTopology = false)
    {
        if ($order == null || count($order) == 0) {
            throw new IllegalArgumentException("Order list must contain values");
        }

        $this->database = $database;
        $this->parameters = new ReorderDatabaseMembersOperationParameters();
        $this->parameters->setMembersOrder(is_array($order) ? StringList::fromArray(array_values($order)) : $order);
        $this->parameters->setFixed($fixedTopology);
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new ReorderDatabaseMembersCommand($conventions, $this->database, $this->parameters);
    }
}
