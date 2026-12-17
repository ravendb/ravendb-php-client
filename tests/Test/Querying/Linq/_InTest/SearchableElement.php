<?php

namespace tests\RavenDB\Test\Querying\Linq\_InTest;

class SearchableElement
{
    private ?array $permittedUsers = null;

    public function getPermittedUsers(): ?array
    {
        return $this->permittedUsers;
    }

    public function setPermittedUsers(?array $permittedUsers): void
    {
        $this->permittedUsers = $permittedUsers;
    }
}
