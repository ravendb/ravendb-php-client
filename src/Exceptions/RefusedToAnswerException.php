<?php

namespace RavenDB\Exceptions;

class RefusedToAnswerException extends AiException
{
    private ?string $refusal = null;
    private ?string $finishReason = null;

    public function getRefusal(): ?string
    {
        return $this->refusal;
    }

    public function setRefusal(?string $refusal): void
    {
        $this->refusal = $refusal;
    }

    public function getFinishReason(): ?string
    {
        return $this->finishReason;
    }

    public function setFinishReason(?string $finishReason): void
    {
        $this->finishReason = $finishReason;
    }
}
