<?php

namespace RavenDB\ServerWide\Commands;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IsDatabaseLoadedCommandResult
{
    #[SerializedName("DatabaseName")]
    private ?string $databaseName = null;

    #[SerializedName("IsLoaded")]
    private ?bool $isLoaded = null;

    public function getDatabaseName(): ?string
    {
        return $this->databaseName;
    }

    public function setDatabaseName(?string $databaseName): void
    {
        $this->databaseName = $databaseName;
    }

    public function isLoaded(): ?bool
    {
        return $this->isLoaded;
    }

    public function setIsLoaded(?bool $isLoaded): void
    {
        $this->isLoaded = $isLoaded;
    }
}
