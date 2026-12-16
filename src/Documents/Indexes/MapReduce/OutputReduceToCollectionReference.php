<?php

namespace RavenDB\Documents\Indexes\MapReduce;

class OutputReduceToCollectionReference
{
    private ?string $id = null;
    private ?array $reduceOutputs = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getReduceOutputs(): ?array
    {
        return $this->reduceOutputs;
    }

    public function setReduceOutputs(?array $reduceOutputs): void
    {
        $this->reduceOutputs = $reduceOutputs;
    }
}
