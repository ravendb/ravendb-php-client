<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Symfony\Component\Serializer\Attribute\SerializedName;

class SchemaDefinition
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;
    #[SerializedName("Schema")]
    private ?string $schema = null;
    #[SerializedName("LastModifiedTime")]
    private ?DateTimeInterface $lastModifiedTime;

    public function __construct()
    {
        $this->lastModifiedTime = new DateTimeImmutable('now', new DateTimeZone('UTC'));
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getSchema(): ?string
    {
        return $this->schema;
    }

    public function setSchema(?string $schema): void
    {
        $this->schema = $schema;
    }

    public function getLastModifiedTime(): ?DateTimeInterface
    {
        return $this->lastModifiedTime;
    }

    public function setLastModifiedTime(?DateTimeInterface $lastModifiedTime): void
    {
        $this->lastModifiedTime = $lastModifiedTime;
    }
}
