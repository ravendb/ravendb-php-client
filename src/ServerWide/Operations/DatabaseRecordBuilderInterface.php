<?php

namespace RavenDB\ServerWide\Operations;

use Closure;
use RavenDB\ServerWide\DatabaseTopology;

interface DatabaseRecordBuilderInterface extends DatabaseRecordBuilderBaseInterface
{
    public function withTopology(DatabaseTopology|Closure $topologyOrBuilder): DatabaseRecordBuilderBaseInterface;

    public function withReplicationFactor(int $replicationFactor): DatabaseRecordBuilderBaseInterface;
}
