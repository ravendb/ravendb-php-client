<?php

namespace RavenDB\ServerWide\Operations\Integrations\PostgreSQL;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PostgreSqlAuthenticationConfiguration
{
    #[SerializedName("Users")]
    private PostgreSqlUserArray $users;

    public function __construct()
    {
        $this->users = new PostgreSqlUserArray();
    }

    public function getUsers(): PostgreSqlUserArray
    {
        return $this->users;
    }

    public function setUsers(PostgreSqlUserArray|array $users): void
    {
        $this->users = is_array($users) ? PostgreSqlUserArray::fromArray($users) : $users;
    }
}
