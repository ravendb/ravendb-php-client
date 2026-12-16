<?php

namespace RavenDB\Documents\Operations\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationHubAccessResult
{
    #[SerializedName("Results")]
    private ?DetailedReplicationHubAccessArray $results = null;

    public function getResults(): ?DetailedReplicationHubAccessArray
    {
        return $this->results;
    }

    public function setResults(?DetailedReplicationHubAccessArray $results): void
    {
        $this->results = $results;
    }
}
