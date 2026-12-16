<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class CompactionProgressBase
{
    #[SerializedName("Message")]
    protected ?string $message = null;

    #[SerializedName("TreeName")]
    protected ?string $treeName = null;

    #[SerializedName("TreeProgress")]
    protected ?int $treeProgress = null;

    #[SerializedName("TreeTotal")]
    protected ?int $treeTotal = null;

    #[SerializedName("GlobalProgress")]
    protected ?int $globalProgress = null;

    #[SerializedName("GlobalTotal")]
    protected ?int $globalTotal = null;

    #[SerializedName("Skipped")]
    protected ?bool $skipped = null;

    #[SerializedName("Processed")]
    protected ?bool $processed = null;

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getTreeName(): ?string
    {
        return $this->treeName;
    }

    public function setTreeName(?string $treeName): void
    {
        $this->treeName = $treeName;
    }

    public function getTreeProgress(): ?int
    {
        return $this->treeProgress;
    }

    public function setTreeProgress(?int $treeProgress): void
    {
        $this->treeProgress = $treeProgress;
    }

    public function getTreeTotal(): ?int
    {
        return $this->treeTotal;
    }

    public function setTreeTotal(?int $treeTotal): void
    {
        $this->treeTotal = $treeTotal;
    }

    public function getGlobalProgress(): ?int
    {
        return $this->globalProgress;
    }

    public function setGlobalProgress(?int $globalProgress): void
    {
        $this->globalProgress = $globalProgress;
    }

    public function getGlobalTotal(): ?int
    {
        return $this->globalTotal;
    }

    public function setGlobalTotal(?int $globalTotal): void
    {
        $this->globalTotal = $globalTotal;
    }

    public function isSkipped(): ?bool
    {
        return $this->skipped;
    }

    public function setSkipped(?bool $skipped): void
    {
        $this->skipped = $skipped;
    }

    public function isProcessed(): ?bool
    {
        return $this->processed;
    }

    public function setProcessed(?bool $processed): void
    {
        $this->processed = $processed;
    }
}
