<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CountsWithSkippedCountAndLastEtag extends CountsWithLastEtag
{
    #[SerializedName('SkippedCount')]
    private ?int $skippedCount = null;

    public function getSkippedCount(): ?int
    {
        return $this->skippedCount;
    }

    public function setSkippedCount(?int $skippedCount): void
    {
        $this->skippedCount = $skippedCount;
    }
}
