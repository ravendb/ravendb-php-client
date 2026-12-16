<?php

namespace RavenDB\Documents\Operations;

class IndeterminateProgressCount implements OperationProgressInterface
{
    private int $processed = 0;

    public function getProcessed(): int
    {
        return $this->processed;
    }

    public function setProcessed(int $processed): void
    {
        $this->processed = $processed;
    }

    public function toJson(): array
    {
        return [
            'Processed' => $this->processed,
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
        if (!$progress instanceof IndeterminateProgressCount) {
            return;
        }

        $this->processed += $progress->getProcessed();
    }
}
