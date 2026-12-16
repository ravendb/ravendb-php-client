<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class SchemaValidationConfiguration implements ResultInterface
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("ValidatorsPerCollection")]
    private ?SchemaDefinitionArray $validatorsPerCollection = null;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getValidatorsPerCollection(): ?SchemaDefinitionArray
    {
        return $this->validatorsPerCollection;
    }

    public function setValidatorsPerCollection(null|SchemaDefinitionArray|array $validatorsPerCollection): void
    {
        $this->validatorsPerCollection = is_array($validatorsPerCollection) ? SchemaDefinitionArray::fromArray($validatorsPerCollection) : $validatorsPerCollection;
    }
}
