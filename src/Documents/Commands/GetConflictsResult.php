<?php

namespace RavenDB\Documents\Commands;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetConflictsResult
{
    #[SerializedName("Id")]
    private ?string $id = null;

    #[SerializedName("Results")]
    private ?ConflictArray $results = null;

    #[SerializedName("LargestEtag")]
    private ?int $largestEtag = null;

    #[SerializedName("TotalResults")]
    private ?int $totalResults = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getResults(): ?ConflictArray
    {
        return $this->results;
    }

    public function setResults(?ConflictArray $results): void
    {
        $this->results = $results;
    }

    public function getLargestEtag(): ?int
    {
        return $this->largestEtag;
    }

    public function setLargestEtag(?int $largestEtag): void
    {
        $this->largestEtag = $largestEtag;
    }

    public function getTotalResults(): ?int
    {
        return $this->totalResults;
    }

    public function setTotalResults(?int $totalResults): void
    {
        $this->totalResults = $totalResults;
    }
}
