<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Operations\Backups\PeriodicBackupConfiguration;
use RavenDB\ServerWide\Operations\OngoingTasks\ServerWideTaskInterface;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ServerWideBackupConfiguration extends PeriodicBackupConfiguration implements ServerWideTaskInterface
{
    #[SerializedName("ExcludedDatabases")]
    private ?StringArray $excludedDatabases = null;

    public function getExcludedDatabases(): ?StringArray
    {
        return $this->excludedDatabases;
    }

    public function setExcludedDatabases(?StringArray $excludedDatabases): void
    {
        $this->excludedDatabases = $excludedDatabases;
    }
}
