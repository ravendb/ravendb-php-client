<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OutgoingReplicationStorageStats
{
    #[SerializedName("InputCount")]
    private ?int $inputCount = null;

    #[SerializedName("ArtificialDocumentSkipCount")]
    private ?int $artificialDocumentSkipCount = null;

    #[SerializedName("SystemDocumentSkipCount")]
    private ?int $systemDocumentSkipCount = null;

    #[SerializedName("ChangeVectorSkipCount")]
    private ?int $changeVectorSkipCount = null;

    public function getInputCount(): ?int
    {
        return $this->inputCount;
    }

    public function setInputCount(?int $inputCount): void
    {
        $this->inputCount = $inputCount;
    }

    public function getArtificialDocumentSkipCount(): ?int
    {
        return $this->artificialDocumentSkipCount;
    }

    public function setArtificialDocumentSkipCount(?int $artificialDocumentSkipCount): void
    {
        $this->artificialDocumentSkipCount = $artificialDocumentSkipCount;
    }

    public function getSystemDocumentSkipCount(): ?int
    {
        return $this->systemDocumentSkipCount;
    }

    public function setSystemDocumentSkipCount(?int $systemDocumentSkipCount): void
    {
        $this->systemDocumentSkipCount = $systemDocumentSkipCount;
    }

    public function getChangeVectorSkipCount(): ?int
    {
        return $this->changeVectorSkipCount;
    }

    public function setChangeVectorSkipCount(?int $changeVectorSkipCount): void
    {
        $this->changeVectorSkipCount = $changeVectorSkipCount;
    }
}
