<?php

namespace RavenDB\Documents\Operations;

interface OperationProgressInterface
{
    public function toJson(): array;

    public function clone(): OperationProgressInterface;

    public function canMerge(): bool;

    public function mergeWith(OperationProgressInterface $progress): void;
}
