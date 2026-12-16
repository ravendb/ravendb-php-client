<?php

namespace RavenDB\Documents\Indexes;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexingPerformanceStats extends IndexingPerformanceBasicStats
{
    #[SerializedName("Id")]
    protected ?int $id = null;

    #[SerializedName("Completed")]
    protected ?DateTimeInterface $completed = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getCompleted(): ?DateTimeInterface
    {
        return $this->completed;
    }

    public function setCompleted(?DateTimeInterface $completed): void
    {
        $this->completed = $completed;
    }
}
