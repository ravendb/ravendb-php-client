<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class TrafficWatchChangeType implements ValueObjectInterface
{
    public const NONE = 'None';
    public const QUERIES = 'Queries';
    public const OPERATIONS = 'Operations';
    public const MULTI_GET = 'MultiGet';
    public const BULK_DOCS = 'BulkDocs';
    public const INDEX = 'Index';
    public const COUNTERS = 'Counters';
    public const HILO = 'Hilo';
    public const SUBSCRIPTIONS = 'Subscriptions';
    public const STREAMS = 'Streams';
    public const DOCUMENTS = 'Documents';
    public const TIME_SERIES = 'TimeSeries';
    public const NOTIFICATIONS = 'Notifications';
    public const CLUSTER_COMMANDS = 'ClusterCommands';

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

    public static function none(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::NONE);
    }

    public function isQueries(): bool
    {
        return $this->value == self::QUERIES;
    }

    public static function queries(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::QUERIES);
    }

    public function isOperations(): bool
    {
        return $this->value == self::OPERATIONS;
    }

    public static function operations(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::OPERATIONS);
    }

    public function isMultiGet(): bool
    {
        return $this->value == self::MULTI_GET;
    }

    public static function multiGet(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::MULTI_GET);
    }

    public function isBulkDocs(): bool
    {
        return $this->value == self::BULK_DOCS;
    }

    public static function bulkDocs(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::BULK_DOCS);
    }

    public function isIndex(): bool
    {
        return $this->value == self::INDEX;
    }

    public static function index(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::INDEX);
    }

    public function isCounters(): bool
    {
        return $this->value == self::COUNTERS;
    }

    public static function counters(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::COUNTERS);
    }

    public function isHilo(): bool
    {
        return $this->value == self::HILO;
    }

    public static function hilo(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::HILO);
    }

    public function isSubscriptions(): bool
    {
        return $this->value == self::SUBSCRIPTIONS;
    }

    public static function subscriptions(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::SUBSCRIPTIONS);
    }

    public function isStreams(): bool
    {
        return $this->value == self::STREAMS;
    }

    public static function streams(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::STREAMS);
    }

    public function isDocuments(): bool
    {
        return $this->value == self::DOCUMENTS;
    }

    public static function documents(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::DOCUMENTS);
    }

    public function isTimeSeries(): bool
    {
        return $this->value == self::TIME_SERIES;
    }

    public static function timeSeries(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::TIME_SERIES);
    }

    public function isNotifications(): bool
    {
        return $this->value == self::NOTIFICATIONS;
    }

    public static function notifications(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::NOTIFICATIONS);
    }

    public function isClusterCommands(): bool
    {
        return $this->value == self::CLUSTER_COMMANDS;
    }

    public static function clusterCommands(): TrafficWatchChangeType
    {
        return new TrafficWatchChangeType(self::CLUSTER_COMMANDS);
    }
}
