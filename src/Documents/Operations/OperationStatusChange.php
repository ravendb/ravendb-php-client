<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\Changes\DatabaseChange;

class OperationStatusChange extends DatabaseChange
{
    private int $operationId = 0;
    private ?OperationState $state = null;

    public function getOperationId(): int
    {
        return $this->operationId;
    }

    public function setOperationId(int $operationId): void
    {
        $this->operationId = $operationId;
    }

    public function getState(): ?OperationState
    {
        return $this->state;
    }

    public function setState(?OperationState $state): void
    {
        $this->state = $state;
    }

    public function toJson(): array
    {
        return [
            'OperationId' => $this->operationId,
            'State' => $this->state?->toJson(),
        ];
    }

    public static function fromJson(array $value): OperationStatusChange
    {
        $change = new OperationStatusChange();
        $change->setOperationId($value['OperationId'] ?? 0);
        $change->setState(isset($value['State']) ? OperationState::fromArray($value['State']) : null);
        return $change;
    }
}
