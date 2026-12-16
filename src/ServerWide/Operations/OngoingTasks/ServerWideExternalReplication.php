<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Type\Duration;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ServerWideExternalReplication implements ServerWideTaskInterface
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("TaskId")]
    private ?int $taskId = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    #[SerializedName("DelayReplicationFor")]
    private ?Duration $delayReplicationFor = null;

    #[SerializedName("TopologyDiscoveryUrls")]
    private ?StringArray $topologyDiscoveryUrls = null;

    #[SerializedName("ExcludedDatabases")]
    private ?StringArray $excludedDatabases = null;

    #[Ignore]
    public function getDefaultTaskName(): string
    {
        return "External Replication to " . implode(",", $this->topologyDiscoveryUrls?->getArrayCopy() ?? []);
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getTaskId(): ?int
    {
        return $this->taskId;
    }

    public function setTaskId(?int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getMentorNode(): ?string
    {
        return $this->mentorNode;
    }

    public function setMentorNode(?string $mentorNode): void
    {
        $this->mentorNode = $mentorNode;
    }

    public function isPinToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function setPinToMentorNode(bool $pinToMentorNode): void
    {
        $this->pinToMentorNode = $pinToMentorNode;
    }

    public function getDelayReplicationFor(): ?Duration
    {
        return $this->delayReplicationFor;
    }

    public function setDelayReplicationFor(?Duration $delayReplicationFor): void
    {
        $this->delayReplicationFor = $delayReplicationFor;
    }

    public function getTopologyDiscoveryUrls(): ?StringArray
    {
        return $this->topologyDiscoveryUrls;
    }

    public function setTopologyDiscoveryUrls(?StringArray $topologyDiscoveryUrls): void
    {
        $this->topologyDiscoveryUrls = $topologyDiscoveryUrls;
    }

    public function getExcludedDatabases(): ?StringArray
    {
        return $this->excludedDatabases;
    }

    public function setExcludedDatabases(?StringArray $excludedDatabases): void
    {
        $this->excludedDatabases = $excludedDatabases;
    }
}
