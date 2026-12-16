<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class NodesTopology
{
    #[SerializedName("Members")]
    private ?NodeIdArray $members = null;

    #[SerializedName("Promotables")]
    private ?NodeIdArray $promotables = null;

    #[SerializedName("Rehabs")]
    private ?NodeIdArray $rehabs = null;

    #[SerializedName("Status")]
    private ?DatabaseGroupNodeStatusMap $status = null;

    #[SerializedName("PriorityOrder")]
    private ?array $priorityOrder = null;

    #[SerializedName("DynamicNodesDistribution")]
    private ?bool $dynamicNodesDistribution = null;

    public function getMembers(): ?NodeIdArray
    {
        return $this->members;
    }

    public function setMembers(?NodeIdArray $members): void
    {
        $this->members = $members;
    }

    public function getPromotables(): ?NodeIdArray
    {
        return $this->promotables;
    }

    public function setPromotables(?NodeIdArray $promotables): void
    {
        $this->promotables = $promotables;
    }

    public function getRehabs(): ?NodeIdArray
    {
        return $this->rehabs;
    }

    public function setRehabs(?NodeIdArray $rehabs): void
    {
        $this->rehabs = $rehabs;
    }

    public function getStatus(): ?DatabaseGroupNodeStatusMap
    {
        return $this->status;
    }

    public function setStatus(?DatabaseGroupNodeStatusMap $status): void
    {
        $this->status = $status;
    }

    public function getPriorityOrder(): ?array
    {
        return $this->priorityOrder;
    }

    public function setPriorityOrder(?array $priorityOrder): void
    {
        $this->priorityOrder = $priorityOrder;
    }

    public function isDynamicNodesDistribution(): ?bool
    {
        return $this->dynamicNodesDistribution;
    }

    public function setDynamicNodesDistribution(?bool $dynamicNodesDistribution): void
    {
        $this->dynamicNodesDistribution = $dynamicNodesDistribution;
    }
}
