<?php

namespace RavenDB\Documents\Queries\Timings;

use Symfony\Component\Serializer\Attribute\SerializedName;

class QueryInspectionNode
{
    #[SerializedName("Operation")]
    private ?string $operation = null;

    /** @var array<string, string>|null */
    #[SerializedName("Parameters")]
    private ?array $parameters = null;

    #[SerializedName("Children")]
    private ?QueryInspectionNodeArray $children = null;

    public function getOperation(): ?string
    {
        return $this->operation;
    }

    public function setOperation(?string $operation): void
    {
        $this->operation = $operation;
    }

    public function getParameters(): ?array
    {
        return $this->parameters;
    }

    public function setParameters(?array $parameters): void
    {
        $this->parameters = $parameters;
    }

    public function getChildren(): ?QueryInspectionNodeArray
    {
        return $this->children;
    }

    public function setChildren(?QueryInspectionNodeArray $children): void
    {
        $this->children = $children;
    }
}
