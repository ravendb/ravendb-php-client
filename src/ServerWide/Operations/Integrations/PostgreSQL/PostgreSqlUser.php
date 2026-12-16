<?php

namespace RavenDB\ServerWide\Operations\Integrations\PostgreSQL;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PostgreSqlUser
{
    #[SerializedName("Username")]
    private ?string $username = null;
    #[SerializedName("Password")]
    private ?string $password = null;

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): void
    {
        $this->username = $username;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
}
