<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetBackupConfigurationScript
{
    #[SerializedName("Exec")]
    private ?string $exec = null;

    #[SerializedName("Arguments")]
    private ?string $arguments = null;

    #[SerializedName("TimeoutInMs")]
    private ?int $timeoutInMs = 10000;

    public function getExec(): ?string
    {
        return $this->exec;
    }

    public function setExec(?string $exec): void
    {
        $this->exec = $exec;
    }

    public function getArguments(): ?string
    {
        return $this->arguments;
    }

    public function setArguments(?string $arguments): void
    {
        $this->arguments = $arguments;
    }

    public function getTimeoutInMs(): ?int
    {
        return $this->timeoutInMs;
    }

    public function setTimeoutInMs(?int $timeoutInMs): void
    {
        $this->timeoutInMs = $timeoutInMs;
    }
}
