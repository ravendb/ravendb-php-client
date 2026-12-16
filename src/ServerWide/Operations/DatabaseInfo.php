<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\ServerWide\DatabaseLockMode;
use RavenDB\ServerWide\DeletionInProgressStatusArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseInfo extends DatabaseState
{
    #[SerializedName("Disabled")]
    private ?bool $disabled = null;

    #[SerializedName("LockMode")]
    private ?DatabaseLockMode $lockMode = null;

    #[SerializedName("IsAdmin")]
    private ?bool $isAdmin = null;

    #[SerializedName("IsEncrypted")]
    private ?bool $isEncrypted = null;

    #[SerializedName("RejectClients")]
    private ?bool $rejectClients = null;

    #[SerializedName("HasRevisionsConfiguration")]
    private ?bool $hasRevisionsConfiguration = null;

    #[SerializedName("HasExpirationConfiguration")]
    private ?bool $hasExpirationConfiguration = null;

    #[SerializedName("HasRefreshConfiguration")]
    private ?bool $hasRefreshConfiguration = null;

    #[SerializedName("HasDataArchivalConfiguration")]
    private ?bool $hasDataArchivalConfiguration = null;

    #[SerializedName("IndexesCount")]
    private ?int $indexesCount = null;

    #[SerializedName("NodesTopology")]
    private ?NodesTopology $nodesTopology = null;

    #[SerializedName("ReplicationFactor")]
    private ?int $replicationFactor = null;

    #[SerializedName("DynamicNodesDistribution")]
    private ?bool $dynamicNodesDistribution = null;

    #[SerializedName("DeletionInProgress")]
    private ?DeletionInProgressStatusArray $deletionInProgress = null;

    #[SerializedName("Environment")]
    private ?string $environment = null;

    public function isDisabled(): ?bool
    {
        return $this->disabled;
    }

    public function setDisabled(?bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getLockMode(): ?DatabaseLockMode
    {
        return $this->lockMode;
    }

    public function setLockMode(?DatabaseLockMode $lockMode): void
    {
        $this->lockMode = $lockMode;
    }

    public function isAdmin(): ?bool
    {
        return $this->isAdmin;
    }

    public function setIsAdmin(?bool $isAdmin): void
    {
        $this->isAdmin = $isAdmin;
    }

    public function isEncrypted(): ?bool
    {
        return $this->isEncrypted;
    }

    public function setIsEncrypted(?bool $isEncrypted): void
    {
        $this->isEncrypted = $isEncrypted;
    }

    public function isRejectClients(): ?bool
    {
        return $this->rejectClients;
    }

    public function setRejectClients(?bool $rejectClients): void
    {
        $this->rejectClients = $rejectClients;
    }

    public function hasRevisionsConfiguration(): ?bool
    {
        return $this->hasRevisionsConfiguration;
    }

    public function setHasRevisionsConfiguration(?bool $hasRevisionsConfiguration): void
    {
        $this->hasRevisionsConfiguration = $hasRevisionsConfiguration;
    }

    public function hasExpirationConfiguration(): ?bool
    {
        return $this->hasExpirationConfiguration;
    }

    public function setHasExpirationConfiguration(?bool $hasExpirationConfiguration): void
    {
        $this->hasExpirationConfiguration = $hasExpirationConfiguration;
    }

    public function hasRefreshConfiguration(): ?bool
    {
        return $this->hasRefreshConfiguration;
    }

    public function setHasRefreshConfiguration(?bool $hasRefreshConfiguration): void
    {
        $this->hasRefreshConfiguration = $hasRefreshConfiguration;
    }

    public function hasDataArchivalConfiguration(): ?bool
    {
        return $this->hasDataArchivalConfiguration;
    }

    public function setHasDataArchivalConfiguration(?bool $hasDataArchivalConfiguration): void
    {
        $this->hasDataArchivalConfiguration = $hasDataArchivalConfiguration;
    }

    public function getIndexesCount(): ?int
    {
        return $this->indexesCount;
    }

    public function setIndexesCount(?int $indexesCount): void
    {
        $this->indexesCount = $indexesCount;
    }

    public function getNodesTopology(): ?NodesTopology
    {
        return $this->nodesTopology;
    }

    public function setNodesTopology(?NodesTopology $nodesTopology): void
    {
        $this->nodesTopology = $nodesTopology;
    }

    public function getReplicationFactor(): ?int
    {
        return $this->replicationFactor;
    }

    public function setReplicationFactor(?int $replicationFactor): void
    {
        $this->replicationFactor = $replicationFactor;
    }

    public function isDynamicNodesDistribution(): ?bool
    {
        return $this->dynamicNodesDistribution;
    }

    public function setDynamicNodesDistribution(?bool $dynamicNodesDistribution): void
    {
        $this->dynamicNodesDistribution = $dynamicNodesDistribution;
    }

    public function getDeletionInProgress(): ?DeletionInProgressStatusArray
    {
        return $this->deletionInProgress;
    }

    public function setDeletionInProgress(?DeletionInProgressStatusArray $deletionInProgress): void
    {
        $this->deletionInProgress = $deletionInProgress;
    }

    public function getEnvironment(): ?string
    {
        return $this->environment;
    }

    public function setEnvironment(?string $environment): void
    {
        $this->environment = $environment;
    }
}
