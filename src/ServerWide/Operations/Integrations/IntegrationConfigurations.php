<?php

namespace RavenDB\ServerWide\Operations\Integrations;

use RavenDB\ServerWide\Operations\Integrations\PostgreSQL\PostgreSqlConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class IntegrationConfigurations
{
    #[SerializedName("PostgreSql")]
    private ?PostgreSqlConfiguration $postgreSql = null;

    public function getPostgreSql(): ?PostgreSqlConfiguration
    {
        return $this->postgreSql;
    }

    public function setPostgreSql(?PostgreSqlConfiguration $postgreSql): void
    {
        $this->postgreSql = $postgreSql;
    }
}
