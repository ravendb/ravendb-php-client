<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class UploadState implements ValueObjectInterface
{
    private const PENDING_UPLOAD = 'PendingUpload';
    private const UPLOADING = 'Uploading';
    private const PENDING_RESPONSE = 'PendingResponse';
    private const DONE = 'Done';
    private const ABORTED = 'Aborted';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isPendingUpload(): bool
    {
        return $this->value == self::PENDING_UPLOAD;
    }

    public static function pendingUpload(): UploadState
    {
        return new UploadState(self::PENDING_UPLOAD);
    }

    public function isUploading(): bool
    {
        return $this->value == self::UPLOADING;
    }

    public static function uploading(): UploadState
    {
        return new UploadState(self::UPLOADING);
    }

    public function isPendingResponse(): bool
    {
        return $this->value == self::PENDING_RESPONSE;
    }

    public static function pendingResponse(): UploadState
    {
        return new UploadState(self::PENDING_RESPONSE);
    }

    public function isDone(): bool
    {
        return $this->value == self::DONE;
    }

    public static function done(): UploadState
    {
        return new UploadState(self::DONE);
    }

    public function isAborted(): bool
    {
        return $this->value == self::ABORTED;
    }

    public static function aborted(): UploadState
    {
        return new UploadState(self::ABORTED);
    }
}
