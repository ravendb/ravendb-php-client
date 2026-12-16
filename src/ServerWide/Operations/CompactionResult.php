<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CompactionResult extends CompactionProgressBase
{
    #[SerializedName("IndexesResults")]
    private ?CompactionResultMap $indexesResults = null;

    #[SerializedName("SizeBeforeCompactionInMb")]
    private ?int $sizeBeforeCompactionInMb = null;

    #[SerializedName("SizeAfterCompactionInMb")]
    private ?int $sizeAfterCompactionInMb = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Progress")]
    private ?CompactionProgress $progress = null;

    #[SerializedName("Messages")]
    private ?array $messages = null;

    public function getIndexesResults(): ?CompactionResultMap
    {
        return $this->indexesResults;
    }

    public function setIndexesResults(?CompactionResultMap $indexesResults): void
    {
        $this->indexesResults = $indexesResults;
    }

    public function getSizeBeforeCompactionInMb(): ?int
    {
        return $this->sizeBeforeCompactionInMb;
    }

    public function setSizeBeforeCompactionInMb(?int $sizeBeforeCompactionInMb): void
    {
        $this->sizeBeforeCompactionInMb = $sizeBeforeCompactionInMb;
    }

    public function getSizeAfterCompactionInMb(): ?int
    {
        return $this->sizeAfterCompactionInMb;
    }

    public function setSizeAfterCompactionInMb(?int $sizeAfterCompactionInMb): void
    {
        $this->sizeAfterCompactionInMb = $sizeAfterCompactionInMb;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getProgress(): ?CompactionProgress
    {
        return $this->progress;
    }

    public function setProgress(?CompactionProgress $progress): void
    {
        $this->progress = $progress;
    }

    public function getMessages(): ?array
    {
        return $this->messages;
    }

    public function setMessages(?array $messages): void
    {
        $this->messages = $messages;
    }
}
