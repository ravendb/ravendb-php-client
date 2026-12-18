<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Extensions\JsonExtensions;
use RavenDB\ServerWide\Operations\RestoreProgress;

class OperationState
{
    private const PROGRESS_TYPES = [
        'Raven.Client.Documents.Operations.DeterminateProgress, Raven.Client' => DeterminateProgress::class,
        'Raven.Client.Documents.Operations.IndeterminateProgress, Raven.Client' => IndeterminateProgress::class,
        'Raven.Client.Documents.Operations.IndeterminateProgressCount, Raven.Client' => IndeterminateProgressCount::class,
        'Raven.Client.ServerWide.Operations.RestoreProgress, Raven.Client' => RestoreProgress::class,
    ];

    private const RESULT_TYPES = [
        'Raven.Client.Documents.Operations.BulkOperationResult, Raven.Client' => BulkOperationResult::class,
        'Raven.Client.Documents.Operations.OperationExceptionResult, Raven.Client' => OperationExceptionResult::class,
    ];

    private ?OperationResultInterface $result = null;
    private ?array $rawResult = null;
    private ?OperationProgressInterface $progress = null;
    private ?OperationStatus $status = null;

    public static function fromArray(array $data): OperationState
    {
        $state = new OperationState();
        $state->status = OperationStatus::tryFrom($data['Status'] ?? '');
        $state->progress = self::createProgress($data['Progress'] ?? null);
        $state->rawResult = $data['Result'] ?? null;
        $state->result = self::createResult($state->rawResult, $state->status);

        return $state;
    }

    private static function createProgress(?array $data): ?OperationProgressInterface
    {
        $progressClass = self::PROGRESS_TYPES[$data['$type'] ?? ''] ?? null;
        if ($progressClass === null) {
            return null;
        }

        return JsonExtensions::getDefaultMapper()->denormalize($data, $progressClass);
    }

    private static function createResult(?array $data, ?OperationStatus $status): ?OperationResultInterface
    {
        if ($data === null) {
            return null;
        }

        $resultClass = self::RESULT_TYPES[$data['$type'] ?? ''] ?? null;
        if ($resultClass === null && $status === OperationStatus::Faulted) {
            $resultClass = OperationExceptionResult::class;
        }

        if ($resultClass === null) {
            return null;
        }

        return JsonExtensions::getDefaultMapper()->denormalize($data, $resultClass);
    }

    public function getResult(): ?OperationResultInterface
    {
        return $this->result;
    }

    public function setResult(?OperationResultInterface $result): void
    {
        $this->result = $result;
    }

    public function getRawResult(): ?array
    {
        return $this->rawResult;
    }

    public function getProgress(): ?OperationProgressInterface
    {
        return $this->progress;
    }

    public function setProgress(?OperationProgressInterface $progress): void
    {
        $this->progress = $progress;
    }

    public function getStatus(): ?OperationStatus
    {
        return $this->status;
    }

    public function setStatus(?OperationStatus $status): void
    {
        $this->status = $status;
    }

    public function toJson(): array
    {
        return [
            'Progress' => $this->progress?->toJson(),
            'Result' => $this->result?->toJson() ?? $this->rawResult,
            'Status' => $this->status?->value,
        ];
    }
}
