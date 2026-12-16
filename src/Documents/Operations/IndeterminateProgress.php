<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Exceptions\NotImplementedException;
use RavenDB\Exceptions\UnsupportedOperationException;

class IndeterminateProgress implements OperationProgressInterface
{
    private ?string $progress = null;

    public function getProgress(): ?string
    {
        return $this->progress;
    }

    public function setProgress(?string $progress): void
    {
        $this->progress = $progress;
    }

    public function toJson(): array
    {
        return [
            'Progress' => $this->progress,
        ];
    }

    public function clone(): OperationProgressInterface
    {
        throw new NotImplementedException();
    }

    public function canMerge(): bool
    {
        return false;
    }

    public function mergeWith(OperationProgressInterface $progress): void
    {
        throw new UnsupportedOperationException();
    }
}
