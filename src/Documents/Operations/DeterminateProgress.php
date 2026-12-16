<?php

namespace RavenDB\Documents\Operations;

class DeterminateProgress implements OperationProgressInterface
{
    private int $processed = 0;
    private int $total = 0;

    public function getProcessed(): int
    {
        return $this->processed;
    }

    public function setProcessed(int $processed): void
    {
        $this->processed = $processed;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function setTotal(int $total): void
    {
        $this->total = $total;
    }

    public function toJson(): array
    {
        return [
            'Processed' => $this->processed,
            'Total' => $this->total,
        ];
    }

    public function clone(): OperationProgressInterface
    {
        return clone $this;
    }

    public function canMerge(): bool
    {
        return true;
    }

    public function mergeWith(OperationProgressInterface $progress): void
    {
        if (!$progress instanceof DeterminateProgress) {
            return;
        }

        $this->processed += $progress->getProcessed();
        $this->total += $progress->getTotal();
    }
}
