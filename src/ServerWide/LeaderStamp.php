<?php

namespace RavenDB\ServerWide;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LeaderStamp
{
    #[SerializedName("Index")]
    private ?int $index = null;
    #[SerializedName("Term")]
    private ?int $term = null;
    #[SerializedName("LeadersTicks")]
    private ?int $leadersTicks = null;

    public function getIndex(): ?int
    {
        return $this->index;
    }

    public function setIndex(?int $index): void
    {
        $this->index = $index;
    }

    public function getTerm(): ?int
    {
        return $this->term;
    }

    public function setTerm(?int $term): void
    {
        $this->term = $term;
    }

    public function getLeadersTicks(): ?int
    {
        return $this->leadersTicks;
    }

    public function setLeadersTicks(?int $leadersTicks): void
    {
        $this->leadersTicks = $leadersTicks;
    }
}
