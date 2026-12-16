<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RevisionsOperationContinuationParameters
{
    #[SerializedName('StartFromEtags')]
    private ?array $startFromEtags = null;

    #[SerializedName('EtagBarriers')]
    private ?array $etagBarriers = null;

    #[SerializedName('NodeTags')]
    private ?array $nodeTags = null;

    public function getStartFromEtags(): ?array
    {
        return $this->startFromEtags;
    }

    public function setStartFromEtags(?array $startFromEtags): void
    {
        $this->startFromEtags = $startFromEtags;
    }

    public function getEtagBarriers(): ?array
    {
        return $this->etagBarriers;
    }

    public function setEtagBarriers(?array $etagBarriers): void
    {
        $this->etagBarriers = $etagBarriers;
    }

    public function getNodeTags(): ?array
    {
        return $this->nodeTags;
    }

    public function setNodeTags(?array $nodeTags): void
    {
        $this->nodeTags = $nodeTags;
    }
}
