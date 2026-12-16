<?php

namespace RavenDB\ServerWide\Commands;

use RavenDB\Http\ServerNodeRole;
use RavenDB\ServerWide\Operations\BuildNumber;
use RavenDB\ServerWide\Operations\OsInfo;
use RavenDB\ServerWide\RachisState;
use Symfony\Component\Serializer\Attribute\SerializedName;

class NodeInfo
{
    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    #[SerializedName("TopologyId")]
    private ?string $topologyId = null;

    #[SerializedName("Certificate")]
    private ?string $certificate = null;

    #[SerializedName("ClusterStatus")]
    private ?string $clusterStatus = null;

    #[SerializedName("NumberOfCores")]
    private ?int $numberOfCores = null;

    #[SerializedName("InstalledMemoryInGb")]
    private ?float $installedMemoryInGb = null;

    #[SerializedName("UsableMemoryInGb")]
    private ?float $usableMemoryInGb = null;

    #[SerializedName("BuildInfo")]
    private ?BuildNumber $buildInfo = null;

    #[SerializedName("OsInfo")]
    private ?OsInfo $osInfo = null;

    #[SerializedName("ServerId")]
    private ?string $serverId = null;

    #[SerializedName("CurrentState")]
    private ?RachisState $currentState = null;

    #[SerializedName("ServerRole")]
    private ?ServerNodeRole $serverRole = null;

    #[SerializedName("HasFixedPort")]
    private ?bool $hasFixedPort = null;

    #[SerializedName("ServerSchemaVersion")]
    private ?int $serverSchemaVersion = null;

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getTopologyId(): ?string
    {
        return $this->topologyId;
    }

    public function setTopologyId(?string $topologyId): void
    {
        $this->topologyId = $topologyId;
    }

    public function getCertificate(): ?string
    {
        return $this->certificate;
    }

    public function setCertificate(?string $certificate): void
    {
        $this->certificate = $certificate;
    }

    public function getClusterStatus(): ?string
    {
        return $this->clusterStatus;
    }

    public function setClusterStatus(?string $clusterStatus): void
    {
        $this->clusterStatus = $clusterStatus;
    }

    public function getNumberOfCores(): ?int
    {
        return $this->numberOfCores;
    }

    public function setNumberOfCores(?int $numberOfCores): void
    {
        $this->numberOfCores = $numberOfCores;
    }

    public function getInstalledMemoryInGb(): ?float
    {
        return $this->installedMemoryInGb;
    }

    public function setInstalledMemoryInGb(?float $installedMemoryInGb): void
    {
        $this->installedMemoryInGb = $installedMemoryInGb;
    }

    public function getUsableMemoryInGb(): ?float
    {
        return $this->usableMemoryInGb;
    }

    public function setUsableMemoryInGb(?float $usableMemoryInGb): void
    {
        $this->usableMemoryInGb = $usableMemoryInGb;
    }

    public function getBuildInfo(): ?BuildNumber
    {
        return $this->buildInfo;
    }

    public function setBuildInfo(?BuildNumber $buildInfo): void
    {
        $this->buildInfo = $buildInfo;
    }

    public function getOsInfo(): ?OsInfo
    {
        return $this->osInfo;
    }

    public function setOsInfo(?OsInfo $osInfo): void
    {
        $this->osInfo = $osInfo;
    }

    public function getServerId(): ?string
    {
        return $this->serverId;
    }

    public function setServerId(?string $serverId): void
    {
        $this->serverId = $serverId;
    }

    public function getCurrentState(): ?RachisState
    {
        return $this->currentState;
    }

    public function setCurrentState(?RachisState $currentState): void
    {
        $this->currentState = $currentState;
    }

    public function getServerRole(): ?ServerNodeRole
    {
        return $this->serverRole;
    }

    public function setServerRole(?ServerNodeRole $serverRole): void
    {
        $this->serverRole = $serverRole;
    }

    public function hasFixedPort(): ?bool
    {
        return $this->hasFixedPort;
    }

    public function setHasFixedPort(?bool $hasFixedPort): void
    {
        $this->hasFixedPort = $hasFixedPort;
    }

    public function getServerSchemaVersion(): ?int
    {
        return $this->serverSchemaVersion;
    }

    public function setServerSchemaVersion(?int $serverSchemaVersion): void
    {
        $this->serverSchemaVersion = $serverSchemaVersion;
    }
}
