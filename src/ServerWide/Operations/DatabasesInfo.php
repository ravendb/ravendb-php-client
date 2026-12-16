<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabasesInfo
{
    #[SerializedName("Databases")]
    private ?DatabaseInfoArray $databases = null;

    public function getDatabases(): ?DatabaseInfoArray
    {
        return $this->databases;
    }

    public function setDatabases(?DatabaseInfoArray $databases): void
    {
        $this->databases = $databases;
    }
}
