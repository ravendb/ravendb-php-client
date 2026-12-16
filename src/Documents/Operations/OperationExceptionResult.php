<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Exceptions\NotImplementedException;

class OperationExceptionResult implements OperationResultInterface
{
    private ?string $type = null;
    private ?string $message = null;
    private ?string $error = null;
    private ?int $statusCode = null;
    private bool $shouldPersist = false;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): void
    {
        $this->error = $error;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function setStatusCode(?int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }

    public function isShouldPersist(): bool
    {
        return $this->shouldPersist;
    }

    public function setShouldPersist(bool $shouldPersist): void
    {
        $this->shouldPersist = $shouldPersist;
    }

    public function toJson(): array
    {
        return [
            'Type' => $this->type,
            'Message' => $this->message,
            'Error' => $this->error,
            'StatusCode' => $this->statusCode,
        ];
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
