<?php

namespace RavenDB\ServerWide\Operations\Integrations\PostgreSQL;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PostgreSqlConfiguration
{
    #[SerializedName("Authentication")]
    private ?PostgreSqlAuthenticationConfiguration $authentication = null;

    public function getAuthentication(): ?PostgreSqlAuthenticationConfiguration
    {
        return $this->authentication;
    }

    public function setAuthentication(?PostgreSqlAuthenticationConfiguration $authentication): void
    {
        $this->authentication = $authentication;
    }
}
