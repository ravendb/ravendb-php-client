<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Exceptions\NotImplementedException;

class OperationMultipleExceptionsResult implements OperationResultInterface
{
    private ?string $message;
    /** @var array<OperationExceptionResult> */
    private array $exceptions = [];

    public function __construct(?string $message = null)
    {
        $this->message = $message;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    /** @return array<OperationExceptionResult> */
    public function getExceptions(): array
    {
        return $this->exceptions;
    }

    public function addException(OperationExceptionResult $exception): void
    {
        $this->exceptions[] = $exception;
    }

    public function toJson(): array
    {
        return [
            'Message' => $this->message,
            'Exceptions' => array_map(fn(OperationExceptionResult $exception) => $exception->toJson(), $this->exceptions),
        ];
    }

    public function isShouldPersist(): bool
    {
        return false;
    }

    public function canMerge(): bool
    {
        return false;
    }

    public function mergeWith(OperationResultInterface $result): void
    {
        throw new NotImplementedException();
    }
}
