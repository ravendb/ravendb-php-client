<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Type\ValueObjectInterface;

class OperationTypes implements ValueObjectInterface
{
    private const NONE = 'None';
    private const DROP = 'Drop';
    private const SUBSCRIPTION = 'Subscription';
    private const REPLICATION = 'Replication';
    private const CLUSTER = 'Cluster';
    private const HEARTBEATS = 'Heartbeats';
    private const PING = 'Ping';
    private const TEST_CONNECTION = 'TestConnection';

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

    public static function none(): OperationTypes
    {
        return new OperationTypes(self::NONE);
    }

    public function isDrop(): bool
    {
        return $this->value == self::DROP;
    }

    public static function drop(): OperationTypes
    {
        return new OperationTypes(self::DROP);
    }

    public function isSubscription(): bool
    {
        return $this->value == self::SUBSCRIPTION;
    }

    public static function subscription(): OperationTypes
    {
        return new OperationTypes(self::SUBSCRIPTION);
    }

    public function isReplication(): bool
    {
        return $this->value == self::REPLICATION;
    }

    public static function replication(): OperationTypes
    {
        return new OperationTypes(self::REPLICATION);
    }

    public function isCluster(): bool
    {
        return $this->value == self::CLUSTER;
    }

    public static function cluster(): OperationTypes
    {
        return new OperationTypes(self::CLUSTER);
    }

    public function isHeartbeats(): bool
    {
        return $this->value == self::HEARTBEATS;
    }

    public static function heartbeats(): OperationTypes
    {
        return new OperationTypes(self::HEARTBEATS);
    }

    public function isPing(): bool
    {
        return $this->value == self::PING;
    }

    public static function ping(): OperationTypes
    {
        return new OperationTypes(self::PING);
    }

    public function isTestConnection(): bool
    {
        return $this->value == self::TEST_CONNECTION;
    }

    public static function testConnection(): OperationTypes
    {
        return new OperationTypes(self::TEST_CONNECTION);
    }
}
