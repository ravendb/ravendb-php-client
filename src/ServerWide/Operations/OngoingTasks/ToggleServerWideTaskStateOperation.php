<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\ServerWide\Operations\VoidServerOperationInterface;

class ToggleServerWideTaskStateOperation implements VoidServerOperationInterface
{
    private string $name;
    private OngoingTaskType $type;
    private bool $disable;

    public function __construct(?string $name, OngoingTaskType $type, bool $disable)
    {
        if ($name === null) {
            throw new IllegalArgumentException("Name cannot be null");
        }

        $this->name = $name;
        $this->type = $type;
        $this->disable = $disable;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new ToggleServerWideTaskStateCommand($this->name, $this->type, $this->disable);
    }
}
