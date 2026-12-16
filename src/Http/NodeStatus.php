<?php

namespace RavenDB\Http;

use DateTime;
use RavenDB\Primitives\NetISO8601Utils;
use Symfony\Component\Serializer\Attribute\SerializedName;

class NodeStatus
{
    private ?string $name = null;
    private bool $connected = false;
    private ?string $errorDetails = null;
    #[SerializedName("LastSent")]
    private ?DateTime $lastSend = null;
    private ?DateTime $lastReply = null;
    private ?string $lastSentMessage = null;
    private int $lastMatchingIndex = 0;

    public function __toString(): string
    {
        return "NodeStatus{" .
            "name='" . $this->name . '\'' .
            ", connected=" . $this->connected .
            ", errorDetails='" . $this->errorDetails . '\'' .
            ", lastSend=" . NetISO8601Utils::format($this->lastSend) .
            ", lastReply=" . NetISO8601Utils::format($this->lastReply) .
            ", lastSentMessage='" . $this->lastSentMessage . '\'' .
            '}';
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function isConnected(): bool
    {
        return $this->connected;
    }

    public function setConnected(bool $connected): void
    {
        $this->connected = $connected;
    }

    public function getErrorDetails(): ?string
    {
        return $this->errorDetails;
    }

    public function setErrorDetails(?string $errorDetails): void
    {
        $this->errorDetails = $errorDetails;
    }

    public function getLastSend(): ?DateTime
    {
        return $this->lastSend;
    }

    public function setLastSend(?DateTime $lastSend): void
    {
        $this->lastSend = $lastSend;
    }

    public function getLastReply(): ?DateTime
    {
        return $this->lastReply;
    }

    public function setLastReply(?DateTime $lastReply): void
    {
        $this->lastReply = $lastReply;
    }

    public function getLastSentMessage(): ?string
    {
        return $this->lastSentMessage;
    }

    public function setLastSentMessage(?string $lastSentMessage): void
    {
        $this->lastSentMessage = $lastSentMessage;
    }

    public function getLastMatchingIndex(): int
    {
        return $this->lastMatchingIndex;
    }

    public function setLastMatchingIndex(int $lastMatchingIndex): void
    {
        $this->lastMatchingIndex = $lastMatchingIndex;
    }
}
