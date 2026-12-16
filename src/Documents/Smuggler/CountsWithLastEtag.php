<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CountsWithLastEtag extends Counts
{
    #[SerializedName('LastEtag')]
    private ?int $lastEtag = null;

    public function getLastEtag(): ?int
    {
        return $this->lastEtag;
    }

    public function setLastEtag(?int $lastEtag): void
    {
        $this->lastEtag = $lastEtag;
    }
}
