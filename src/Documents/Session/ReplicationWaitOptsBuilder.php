<?php

namespace RavenDB\Documents\Session;

use RavenDB\Documents\Commands\Batches\ReplicationBatchOptions;
use RavenDB\Type\Duration;

class ReplicationWaitOptsBuilder
{
    public function __construct(private readonly ReplicationBatchOptions $options)
    {
    }

    public function withTimeout(Duration $timeout): ReplicationWaitOptsBuilder
    {
        $this->options->setWaitForReplicasTimeout($timeout);
        return $this;
    }

    public function throwOnTimeout(bool $shouldThrow): ReplicationWaitOptsBuilder
    {
        $this->options->setThrowOnTimeoutInWaitForReplicas($shouldThrow);
        return $this;
    }

    public function numberOfReplicas(int $replicas): ReplicationWaitOptsBuilder
    {
        $this->options->setNumberOfReplicasToWaitFor($replicas);
        return $this;
    }

    public function majority(bool $waitForMajority): ReplicationWaitOptsBuilder
    {
        $this->options->setMajority($waitForMajority);
        return $this;
    }
}
