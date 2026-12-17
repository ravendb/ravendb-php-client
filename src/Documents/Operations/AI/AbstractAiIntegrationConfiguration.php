<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\Etl\EtlConfiguration;
use RavenDB\Documents\Operations\Etl\Transformation;
use RavenDB\Documents\Operations\Etl\TransformationList;
use RavenDB\Exceptions\UnsupportedOperationException;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AbstractAiIntegrationConfiguration extends EtlConfiguration
{
    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    #[SerializedName("Collection")]
    private ?string $collection = null;

    #[Ignore]
    private ?AiConnectionString $connection = null;

    #[Ignore]
    private bool $testMode = false;

    #[Ignore]
    public function getAiConnectorType(): AiConnectorType
    {
        return $this->connection?->getActiveProvider() ?? AiConnectorType::none();
    }

    #[Ignore]
    public function getDestination(): ?string
    {
        return $this->identifier;
    }

    #[Ignore]
    public function getDefaultTaskName(): ?string
    {
        return $this->identifier;
    }

    public function generateIdentifier(): ?string
    {
        return AiTaskIdentifierHelper::generateIdentifier($this->getName());
    }

    public function validateIdentifier(?array &$errors = null): bool
    {
        return AiTaskIdentifierHelper::validateIdentifier($this->identifier, $errors);
    }

    public function usingEncryptedCommunicationChannel(): bool
    {
        return $this->connection?->usingEncryptedCommunicationChannel() ?? false;
    }

    #[Ignore]
    abstract public function getTransformationName(): string;

    #[Ignore]
    public function getTransforms(): ?TransformationList
    {
        return TransformationList::fromArray([$this->createTransformation()]);
    }

    public function setTransforms(null|TransformationList|array $transforms): void
    {
        throw new UnsupportedOperationException((new \ReflectionClass($this))->getShortName() . " doesn't support multiple transformations. Set its transformation property instead.");
    }

    abstract protected function createTransformation(): Transformation;

    protected function validateCommon(array &$errors, string $taskTypeName, bool $validateName, bool $validateIdentifier): void
    {
        if ($validateIdentifier) {
            AiTaskIdentifierHelper::validateIdentifier($this->identifier, $identifierErrors);
            array_push($errors, ...$identifierErrors);
        }

        if ($validateName && empty($this->getName())) {
            $errors[] = "Name of " . $taskTypeName . " configuration cannot be empty";
        }

        if (!$this->testMode && empty($this->getConnectionStringName())) {
            $errors[] = "ConnectionStringName cannot be empty";
        }

        if (!$this->testMode) {
            $this->connection?->validate($errors);
        }

        if (empty($this->collection)) {
            $errors[] = "Collection must be provided";
        }
    }

    protected function assertConnectionModelType(array &$errors, AiModelType $expected, string $taskTypeName): void
    {
        if ($this->connection !== null && (string)$this->connection->getModelType() !== (string)$expected) {
            $errors[] = "ModelType of " . $taskTypeName . " configuration must be " . $expected;
        }
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getCollection(): ?string
    {
        return $this->collection;
    }

    public function setCollection(?string $collection): void
    {
        $this->collection = $collection;
    }

    public function getConnection(): ?AiConnectionString
    {
        return $this->connection;
    }

    public function setConnection(?AiConnectionString $connection): void
    {
        $this->connection = $connection;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function setTestMode(bool $testMode): void
    {
        $this->testMode = $testMode;
    }
}
