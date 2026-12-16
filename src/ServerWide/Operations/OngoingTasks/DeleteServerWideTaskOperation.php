<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\ServerWide\Operations\VoidServerOperationInterface;

class DeleteServerWideTaskOperation implements VoidServerOperationInterface
{
    private string $name;
    private OngoingTaskType $type;

    public function __construct(?string $name, OngoingTaskType $type)
    {
        if ($name === null) {
            throw new IllegalArgumentException("Name cannot be null");
        }

        $this->name = $name;
        $this->type = $type;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new DeleteServerWideTaskCommand($this->name, $this->type);
    }
}
