<?php

namespace RavenDB\Documents\Session;

class EntityInfo
{
    private ?string $id = null;
    private ?object $entity = null;
    private bool $isDeleted = false;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getEntity(): ?object
    {
        return $this->entity;
    }

    public function setEntity(?object $entity): void
    {
        $this->entity = $entity;
    }

    public function isDeleted(): ?bool
    {
        return $this->isDeleted;
    }

    public function setDeleted(?bool $isDeleted): void
    {
        $this->isDeleted = $isDeleted;
    }
}
