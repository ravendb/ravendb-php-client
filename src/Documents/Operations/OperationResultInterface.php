<?php

namespace RavenDB\Documents\Operations;

interface OperationResultInterface
{
    public function getMessage(): ?string;

    public function toJson(): array;

    public function isShouldPersist(): bool;

    public function canMerge(): bool;

    public function mergeWith(OperationResultInterface $result): void;
}
