<?php

namespace RavenDB\Documents\AI;

use RavenDB\Documents\Operations\AI\AiUsage;
use RavenDB\Type\Duration;

class AiAnswer
{
    private mixed $answer = null;
    private ?AiConversationResult $status = null;
    private ?AiUsage $usage = null;
    private ?Duration $elapsed = null;

    public function __construct(?AiConversationResult $status = null, mixed $answer = null, ?AiUsage $usage = null, ?Duration $elapsed = null)
    {
        $this->status = $status;
        $this->answer = $answer;
        $this->usage = $usage;
        $this->elapsed = $elapsed;
    }

    public function getAnswer(): mixed
    {
        return $this->answer;
    }

    public function getStatus(): ?AiConversationResult
    {
        return $this->status;
    }

    public function getUsage(): ?AiUsage
    {
        return $this->usage;
    }

    public function getElapsed(): ?Duration
    {
        return $this->elapsed;
    }
}
