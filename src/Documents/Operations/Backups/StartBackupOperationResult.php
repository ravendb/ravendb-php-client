<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Operations\OperationIdResult;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Serializer\Serializer;

class StartBackupOperationResult
{
    #[SerializedName("ResponsibleNode")]
    private ?string $responsibleNode = null;

    #[SerializedName("OperationId")]
    private int $operationId = 0;

    public function getResponsibleNode(): ?string
    {
        return $this->responsibleNode;
    }

    public function setResponsibleNode(?string $responsibleNode): void
    {
        $this->responsibleNode = $responsibleNode;
    }

    public function getOperationId(): int
    {
        return $this->operationId;
    }

    public function setOperationId(int $operationId): void
    {
        $this->operationId = $operationId;
    }

    public static function toOperationIdResult(Serializer $mapper, string $response): OperationIdResult
    {
        $data = json_decode($response, true);

        /** @var StartBackupOperationResult $result */
        $result = $mapper->denormalize($data, StartBackupOperationResult::class);
        /** @var OperationIdResult $operationIdResult */
        $operationIdResult = $mapper->denormalize($data, OperationIdResult::class);
        $operationIdResult->setOperationNodeTag($operationIdResult->getOperationNodeTag() ?? $result->getResponsibleNode());
        $operationIdResult->setResult($result);

        return $operationIdResult;
    }
}
