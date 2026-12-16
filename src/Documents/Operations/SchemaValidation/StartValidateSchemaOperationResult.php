<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Documents\Operations\OperationIdResult;
use Symfony\Component\Serializer\Attribute\SerializedName;

class StartValidateSchemaOperationResult extends OperationIdResult
{
    #[SerializedName("ResponsibleNode")]
    private ?string $responsibleNode = null;

    public function getResponsibleNode(): ?string
    {
        return $this->responsibleNode;
    }

    public function setResponsibleNode(?string $responsibleNode): void
    {
        $this->responsibleNode = $responsibleNode;
    }
}
