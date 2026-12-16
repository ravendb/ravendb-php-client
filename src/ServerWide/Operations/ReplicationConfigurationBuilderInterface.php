<?php

namespace RavenDB\ServerWide\Operations;

interface ReplicationConfigurationBuilderInterface
{
    public function addExternalReplication(object|array $configuration): ReplicationConfigurationBuilderInterface;

    public function addPullReplicationSink(object|array $configuration): ReplicationConfigurationBuilderInterface;

    public function addPullReplicationHub(object|array $configuration): ReplicationConfigurationBuilderInterface;
}
