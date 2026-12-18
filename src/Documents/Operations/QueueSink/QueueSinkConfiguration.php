<?php

namespace RavenDB\Documents\Operations\QueueSink;

use RavenDB\Documents\Operations\Etl\Queue\QueueBrokerType;
use RavenDB\Documents\Operations\Etl\Queue\QueueConnectionString;
use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class QueueSinkConfiguration
{
    #[SerializedName("BrokerType")]
    private ?QueueBrokerType $brokerType = null;

    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Scripts")]
    private ?QueueSinkScriptList $scripts = null;

    private ?QueueConnectionString $connection = null;

    public function __construct()
    {
        $this->scripts = new QueueSinkScriptList();
    }

    public function initialize(QueueConnectionString $connectionString): void
    {
        $this->connection = $connectionString;
    }

    /**
     * Connection string settings are not validated; only the configuration itself and the broker type match are.
     */
    public function validate(?array &$errors, bool $validateName = true, bool $validateConnection = true): bool
    {
        if ($validateConnection && $this->connection === null) {
            throw new IllegalStateException("Queue Sink configuration must be initialized");
        }

        $errors = [];

        if ($validateName && empty($this->name)) {
            $errors[] = "Name of Queue Sink configuration cannot be empty";
        }

        if (empty($this->connectionStringName)) {
            $errors[] = "ConnectionStringName cannot be empty";
        }

        if (count($this->scripts ?? []) == 0) {
            throw new IllegalStateException("'Scripts' list cannot be empty.");
        }

        $uniqueNames = [];
        foreach ($this->scripts as $script) {
            if (trim($script->getScript() ?? '') === '') {
                $errors[] = "Script '" . $this->name . "' must not be empty";
            }

            $key = strtolower($script->getName() ?? '');
            if (array_key_exists($key, $uniqueNames)) {
                $errors[] = "Script name '" . $script->getName() . "' name is already defined. The script names need to be unique";
            }
            $uniqueNames[$key] = true;
        }

        if ($this->brokerType?->isAzureServiceBus()) {
            foreach ($this->scripts as $script) {
                foreach ($script->getQueues() ?? [] as $entry) {
                    $error = self::validateAzureServiceBusEntry($entry);
                    if ($error !== null) {
                        $errors[] = "Script '" . $script->getName() . "': " . $error;
                    }
                }
            }
        }

        if ($this->connection !== null && $this->brokerType?->getValue() != $this->connection->getBrokerType()?->getValue()) {
            $errors[] = "Broker type must be the same in the Queue Sink configuration and in Connection string.";
            return false;
        }

        return empty($errors);
    }

    private static function validateAzureServiceBusEntry(?string $entry): ?string
    {
        if ($entry === null || trim($entry) === '') {
            return "Azure Service Bus source entry cannot be empty.";
        }

        if (!str_contains($entry, ';')) {
            return null;
        }

        $parts = explode(';', $entry);
        if (count($parts) == 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
            return null;
        }

        return "Azure Service Bus subscription source '" . $entry . "' is invalid. Use '<topic>;<subscription>' with a single ';' separator and both parts non-empty.";
    }

    #[Ignore]
    public function getTaskKey(): int
    {
        return $this->taskId;
    }

    #[Ignore]
    public function getDefaultTaskName(): string
    {
        return "Queue Sink to " . $this->connectionStringName;
    }

    #[Ignore]
    public function getTaskName(): ?string
    {
        return $this->name;
    }

    #[Ignore]
    public function isResourceIntensive(): bool
    {
        return false;
    }

    #[Ignore]
    public function isPinnedToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function getBrokerType(): ?QueueBrokerType
    {
        return $this->brokerType;
    }

    public function setBrokerType(?QueueBrokerType $brokerType): void
    {
        $this->brokerType = $brokerType;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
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

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getScripts(): ?QueueSinkScriptList
    {
        return $this->scripts;
    }

    public function setScripts(null|QueueSinkScriptList|array $scripts): void
    {
        $this->scripts = is_array($scripts) ? QueueSinkScriptList::fromArray($scripts) : $scripts;
    }
}
