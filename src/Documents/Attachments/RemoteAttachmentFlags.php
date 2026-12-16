<?php

namespace RavenDB\Documents\Attachments;

use RavenDB\Type\ValueObjectInterface;

class RemoteAttachmentFlags implements ValueObjectInterface
{
    private const NONE = 'None';
    private const REMOTE = 'Remote';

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

    public function isNone(): bool
    {
        return $this->value == self::NONE;
    }

    public function isRemote(): bool
    {
        return $this->value == self::REMOTE;
    }

    public static function fromValue(string|int $value): RemoteAttachmentFlags
    {
        return match ($value) {
            0, '0' => self::none(),
            1, '1' => self::remote(),
            default => new RemoteAttachmentFlags($value),
        };
    }

    public static function none(): RemoteAttachmentFlags
    {
        return new RemoteAttachmentFlags(self::NONE);
    }

    public static function remote(): RemoteAttachmentFlags
    {
        return new RemoteAttachmentFlags(self::REMOTE);
    }
}
