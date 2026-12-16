<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6345Test;

class SomeClass
{
    private ?string $culture = null;
    private int $modelId = 0;
    private ?string $catalogId = null;

    public function getCulture(): ?string
    {
        return $this->culture;
    }

    public function setCulture(?string $culture): void
    {
        $this->culture = $culture;
    }

    public function getModelId(): int
    {
        return $this->modelId;
    }

    public function setModelId(int $modelId): void
    {
        $this->modelId = $modelId;
    }

    public function getCatalogId(): ?string
    {
        return $this->catalogId;
    }

    public function setCatalogId(?string $catalogId): void
    {
        $this->catalogId = $catalogId;
    }
}
