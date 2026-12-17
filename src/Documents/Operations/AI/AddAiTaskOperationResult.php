<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\Etl\AddEtlOperationResult;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AddAiTaskOperationResult extends AddEtlOperationResult
{
    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }
}
