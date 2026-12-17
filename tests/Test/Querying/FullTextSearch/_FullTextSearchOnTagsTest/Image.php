<?php

namespace tests\RavenDB\Test\Querying\FullTextSearch\_FullTextSearchOnTagsTest;

class Image
{
    private ?string $id = null;
    private ?string $name = null;
    private ?array $users = null;
    private ?array $tags = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getUsers(): ?array
    {
        return $this->users;
    }

    public function setUsers(?array $users): void
    {
        $this->users = $users;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): void
    {
        $this->tags = $tags;
    }
}
