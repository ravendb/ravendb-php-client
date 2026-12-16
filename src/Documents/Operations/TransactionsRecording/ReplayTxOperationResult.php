<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplayTxOperationResult
{
    #[SerializedName("ExecutedCommandsAmount")]
    private int $executedCommandsAmount = 0;

    public function getExecutedCommandsAmount(): int
    {
        return $this->executedCommandsAmount;
    }

    public function setExecutedCommandsAmount(int $executedCommandsAmount): void
    {
        $this->executedCommandsAmount = $executedCommandsAmount;
    }

    public function getMessage(): string
    {
        return "Processed " . $this->executedCommandsAmount . " commands.";
    }
}
