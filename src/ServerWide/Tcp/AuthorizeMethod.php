<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Type\ValueObjectInterface;

class AuthorizeMethod implements ValueObjectInterface
{
    private const SERVER = 'Server';
    private const PULL_REPLICATION = 'PullReplication';
    private const PUSH_REPLICATION = 'PushReplication';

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

    public function isServer(): bool
    {
        return $this->value == self::SERVER;
    }

    public static function server(): AuthorizeMethod
    {
        return new AuthorizeMethod(self::SERVER);
    }

    public function isPullReplication(): bool
    {
        return $this->value == self::PULL_REPLICATION;
    }

    public static function pullReplication(): AuthorizeMethod
    {
        return new AuthorizeMethod(self::PULL_REPLICATION);
    }

    public function isPushReplication(): bool
    {
        return $this->value == self::PUSH_REPLICATION;
    }

    public static function pushReplication(): AuthorizeMethod
    {
        return new AuthorizeMethod(self::PUSH_REPLICATION);
    }
}
