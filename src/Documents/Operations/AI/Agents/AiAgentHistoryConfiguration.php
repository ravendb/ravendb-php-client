<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\Duration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentHistoryConfiguration
{
    #[SerializedName("HistoryExpirationInSec")]
    private ?int $historyExpirationInSec = null;

    public function __construct(?Duration $expiration = null)
    {
        if ($expiration !== null) {
            $this->historyExpirationInSec = intval($expiration->getSeconds());
        }
    }

    public function getHistoryExpirationInSec(): ?int
    {
        return $this->historyExpirationInSec;
    }

    public function setHistoryExpirationInSec(?int $historyExpirationInSec): void
    {
        $this->historyExpirationInSec = $historyExpirationInSec;
    }
}
