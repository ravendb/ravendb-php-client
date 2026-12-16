<?php

namespace tests\RavenDB\Test\MailingList\_ComplexIndexMergeTest;

class Entity
{
    private ?Ref $entityARef = null;
    private ?Ref $entityBRef = null;

    public function getEntityARef(): ?Ref
    {
        return $this->entityARef;
    }

    public function setEntityARef(?Ref $entityARef): void
    {
        $this->entityARef = $entityARef;
    }

    public function getEntityBRef(): ?Ref
    {
        return $this->entityBRef;
    }

    public function setEntityBRef(?Ref $entityBRef): void
    {
        $this->entityBRef = $entityBRef;
    }
}
