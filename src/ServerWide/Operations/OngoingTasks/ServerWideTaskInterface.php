<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Type\StringArray;

interface ServerWideTaskInterface
{
    public function getExcludedDatabases(): ?StringArray;

    public function setExcludedDatabases(?StringArray $excludedDatabases): void;
}
