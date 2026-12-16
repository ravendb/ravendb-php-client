<?php

namespace RavenDB\ServerWide\Operations;

interface TopologyConfigurationBuilderInterface
{
    public function addNode(string $nodeTag): TopologyConfigurationBuilderInterface;

    public function enableDynamicNodesDistribution(): TopologyConfigurationBuilderInterface;
}
