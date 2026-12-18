<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use RavenDB\Documents\Indexes\IndexLockMode;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Indexes\IndexSourceType;
use RavenDB\Documents\Indexes\IndexType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EssentialIndexInformation
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("LockMode")]
    private ?IndexLockMode $lockMode = null;

    #[SerializedName("Priority")]
    private ?IndexPriority $priority = null;

    #[SerializedName("Type")]
    private ?IndexType $type = null;

    #[SerializedName("SourceType")]
    private ?IndexSourceType $sourceType = null;

    #[SerializedName("ArchivedDataProcessingBehavior")]
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getLockMode(): ?IndexLockMode
    {
        return $this->lockMode;
    }

    public function setLockMode(?IndexLockMode $lockMode): void
    {
        $this->lockMode = $lockMode;
    }

    public function getPriority(): ?IndexPriority
    {
        return $this->priority;
    }

    public function setPriority(?IndexPriority $priority): void
    {
        $this->priority = $priority;
    }

    public function getType(): ?IndexType
    {
        return $this->type;
    }

    public function setType(?IndexType $type): void
    {
        $this->type = $type;
    }

    public function getSourceType(): ?IndexSourceType
    {
        return $this->sourceType;
    }

    public function setSourceType(?IndexSourceType $sourceType): void
    {
        $this->sourceType = $sourceType;
    }

    public function getArchivedDataProcessingBehavior(): ?ArchivedDataProcessingBehavior
    {
        return $this->archivedDataProcessingBehavior;
    }

    public function setArchivedDataProcessingBehavior(?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior): void
    {
        $this->archivedDataProcessingBehavior = $archivedDataProcessingBehavior;
    }
}
