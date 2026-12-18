<?php

namespace RavenDB\Documents\Session;

use RavenDB\Http\Topology;
use RavenDB\Primitives\EventArgs;

class TopologyUpdatedEventArgs extends EventArgs
{
    private Topology $topology;
    private ?string $reason;

    public function __construct(Topology $topology, ?string $reason = null)
    {
        $this->topology = $topology;
        $this->reason = $reason;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function getTopology(): Topology
    {
        return $this->topology;
    }
}
