<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Type\ValueObjectInterface;

class TcpConnectionStatus implements ValueObjectInterface
{
    private const OK = 'Ok';
    private const AUTHORIZATION_FAILED = 'AuthorizationFailed';
    private const TCP_VERSION_MISMATCH = 'TcpVersionMismatch';
    private const INVALID_NETWORK_TOPOLOGY = 'InvalidNetworkTopology';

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

    public function isOk(): bool
    {
        return $this->value == self::OK;
    }

    public static function ok(): TcpConnectionStatus
    {
        return new TcpConnectionStatus(self::OK);
    }

    public function isAuthorizationFailed(): bool
    {
        return $this->value == self::AUTHORIZATION_FAILED;
    }

    public static function authorizationFailed(): TcpConnectionStatus
    {
        return new TcpConnectionStatus(self::AUTHORIZATION_FAILED);
    }

    public function isTcpVersionMismatch(): bool
    {
        return $this->value == self::TCP_VERSION_MISMATCH;
    }

    public static function tcpVersionMismatch(): TcpConnectionStatus
    {
        return new TcpConnectionStatus(self::TCP_VERSION_MISMATCH);
    }

    public function isInvalidNetworkTopology(): bool
    {
        return $this->value == self::INVALID_NETWORK_TOPOLOGY;
    }

    public static function invalidNetworkTopology(): TcpConnectionStatus
    {
        return new TcpConnectionStatus(self::INVALID_NETWORK_TOPOLOGY);
    }
}
