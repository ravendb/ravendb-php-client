<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Type\Duration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class PullReplicationDefinition
{
    #[SerializedName("DelayReplicationFor")]
    private ?Duration $delayReplicationFor = null;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    #[SerializedName("Mode")]
    private ?PullReplicationMode $mode = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("WithFiltering")]
    private bool $withFiltering = false;

    #[SerializedName("PreventDeletionsMode")]
    private ?PreventDeletionsMode $preventDeletionsMode = null;

    public function __construct(?string $name = null, ?Duration $delay = null, ?string $mentor = null)
    {
        $this->name = $name;
        $this->delayReplicationFor = $delay;
        $this->mentorNode = $mentor;
        $this->mode = PullReplicationMode::hubToSink();
        $this->preventDeletionsMode = PreventDeletionsMode::none();
    }

    public function getDelayReplicationFor(): ?Duration
    {
        return $this->delayReplicationFor;
    }

    public function setDelayReplicationFor(?Duration $delayReplicationFor): void
    {
        $this->delayReplicationFor = $delayReplicationFor;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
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

    public function getMode(): ?PullReplicationMode
    {
        return $this->mode;
    }

    public function setMode(?PullReplicationMode $mode): void
    {
        $this->mode = $mode;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function isWithFiltering(): bool
    {
        return $this->withFiltering;
    }

    public function setWithFiltering(bool $withFiltering): void
    {
        $this->withFiltering = $withFiltering;
    }

    public function getPreventDeletionsMode(): ?PreventDeletionsMode
    {
        return $this->preventDeletionsMode;
    }

    public function setPreventDeletionsMode(?PreventDeletionsMode $preventDeletionsMode): void
    {
        $this->preventDeletionsMode = $preventDeletionsMode;
    }

    public function toJson(): array
    {
        return [
            'Name' => $this->name,
            'TaskId' => $this->taskId,
            'Disabled' => $this->disabled,
            'MentorNode' => $this->mentorNode,
            'PinToMentorNode' => $this->pinToMentorNode,
            'DelayReplicationFor' => ($this->delayReplicationFor ?? Duration::zero())->format(),
            'Mode' => $this->mode?->getValue(),
            'WithFiltering' => $this->withFiltering,
            'PreventDeletionsMode' => $this->preventDeletionsMode?->getValue(),
        ];
    }

    public function toAuditJson(): array
    {
        return $this->toJson();
    }
}
