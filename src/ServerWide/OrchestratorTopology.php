<?php

namespace RavenDB\ServerWide;

class OrchestratorTopology extends DatabaseTopology
{
    public function update(DatabaseTopology $topology): void
    {
        $this->setMembers($topology->getMembers());
        $this->setPromotables($topology->getPromotables());
        $this->setRehabs($topology->getRehabs());

        $this->setPredefinedMentors($topology->getPredefinedMentors());
        $this->setDemotionReasons($topology->getDemotionReasons());
        $this->setPromotablesStatus($topology->getPromotablesStatus());

        $this->setStamp($topology->getStamp());
        $this->setPriorityOrder($topology->getPriorityOrder());
        $this->setNodesModifiedAt($topology->getNodesModifiedAt());

        $this->setReplicationFactor($topology->getReplicationFactor());
        $this->setDynamicNodesDistribution($topology->isDynamicNodesDistribution());
    }
}
