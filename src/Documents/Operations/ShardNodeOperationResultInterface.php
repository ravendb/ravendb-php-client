<?php

namespace RavenDB\Documents\Operations;

interface ShardNodeOperationResultInterface extends OperationResultInterface
{
    public function getShardNumber(): int;

    public function setShardNumber(int $shardNumber): void;

    public function getNodeTag(): ?string;

    public function setNodeTag(?string $nodeTag): void;

    public function getResult(): ?OperationResultInterface;

    public function setResult(?OperationResultInterface $result): void;
}
