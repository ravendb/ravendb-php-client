<?php

namespace RavenDB\Documents\Operations\QueueSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class QueueSinkScript
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Queues")]
    private ?array $queues = null;

    #[SerializedName("Script")]
    private ?string $script = null;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getQueues(): ?array
    {
        return $this->queues;
    }

    public function setQueues(?array $queues): void
    {
        $this->queues = $queues;
    }

    public function getScript(): ?string
    {
        return $this->script;
    }

    public function setScript(?string $script): void
    {
        $this->script = $script;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }
}
