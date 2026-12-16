<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Replication\ReplicationNode;
use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class ExternalReplicationBase extends ReplicationNode
{
    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    public function __construct(?string $database = null, ?string $connectionStringName = null)
    {
        if ($database === null && $connectionStringName === null) {
            return;
        }

        if (empty($connectionStringName)) {
            throw new IllegalArgumentException("ConnectionStringName cannot be null or empty");
        }

        if (empty($database)) {
            throw new IllegalArgumentException("Database cannot be null or empty");
        }

        $this->setDatabase($database);
        $this->connectionStringName = $connectionStringName;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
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

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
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

    public function isPinnedToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function getTaskName(): ?string
    {
        return $this->name;
    }

    public function getDefaultTaskName(): string
    {
        return "External Replication to " . $this->connectionStringName;
    }

    public function isResourceIntensive(): bool
    {
        return false;
    }

    public function assertValidReplication(): void
    {
        if (empty($this->connectionStringName)) {
            throw new IllegalArgumentException("ConnectionStringName cannot be null or empty");
        }
    }

    /**
     * @param ExternalReplicationBase[] $replicationTasks
     */
    public static function removeExternalReplication(array &$replicationTasks, int $taskId): void
    {
        foreach ($replicationTasks as $key => $task) {
            if ($task->getTaskId() == $taskId) {
                unset($replicationTasks[$key]);
                $replicationTasks = array_values($replicationTasks);
                return;
            }
        }
    }

    public function isEqualTo(ReplicationNode $other): bool
    {
        if (!$other instanceof ExternalReplicationBase) {
            return false;
        }

        return self::equalsIgnoreCase($this->connectionStringName, $other->connectionStringName)
            && self::equalsIgnoreCase($this->getDatabase(), $other->getDatabase())
            && $this->taskId == $other->taskId;
    }

    public function toJson(): array
    {
        $json = parent::toJson();
        $json['TaskId'] = $this->taskId;
        $json['Name'] = $this->name;
        $json['MentorNode'] = $this->mentorNode;
        $json['PinToMentorNode'] = $this->pinToMentorNode;
        $json['ConnectionStringName'] = $this->connectionStringName;

        return $json;
    }

    public function toAuditJson(): array
    {
        return $this->toJson();
    }
}
