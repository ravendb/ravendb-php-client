<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CollectionRevisionsStatistics implements ResultInterface
{
    #[SerializedName("CountOfRevisions")]
    private ?int $countOfRevisions = null;

    #[SerializedName("Collections")]
    private array $collections = [];

    public function getCountOfRevisions(): ?int
    {
        return $this->countOfRevisions;
    }

    public function setCountOfRevisions(?int $countOfRevisions): void
    {
        $this->countOfRevisions = $countOfRevisions;
    }

    public function getCollections(): array
    {
        return $this->collections;
    }

    public function setCollections(array $collections): void
    {
        $this->collections = $collections;
    }
}
