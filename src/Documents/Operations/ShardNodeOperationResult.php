<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Exceptions\UnsupportedOperationException;

abstract class ShardNodeOperationResult implements ShardNodeOperationResultInterface
{
    private int $shardNumber = 0;
    private ?string $nodeTag = null;
    private ?OperationResultInterface $result = null;

    public function getShardNumber(): int
    {
        return $this->shardNumber;
    }

    public function setShardNumber(int $shardNumber): void
    {
        $this->shardNumber = $shardNumber;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getResult(): ?OperationResultInterface
    {
        return $this->result;
    }

    public function setResult(?OperationResultInterface $result): void
    {
        $this->result = $result;
    }

    public function getMessage(): ?string
    {
        return null;
    }

    public function toJson(): array
    {
        return [
            'ShardNumber' => $this->shardNumber,
            'NodeTag' => $this->nodeTag,
            'Result' => $this->result?->toJson(),
        ];
    }

    public function canMerge(): bool
    {
        return false;
    }

    public function mergeWith(OperationResultInterface $result): void
    {
        throw new UnsupportedOperationException();
    }
}
