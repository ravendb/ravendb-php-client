<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Exceptions\IllegalArgumentException;

class TcpConnectionHeaderMessage
{
    public const PING_BASE_LINE = -1;
    public const NONE_BASE_LINE = -1;
    public const DROP_BASE_LINE = -2;
    public const CLUSTER_BASE_LINE = 10;
    public const CLUSTER_WITH_MULTI_TREE = 52_000;
    public const CLUSTER_WITH_TCP_COMPRESSION = 54_000;
    public const HEARTBEATS_BASE_LINE = 20;
    public const HEARTBEATS_41200 = 41_200;
    public const HEARTBEATS_42000 = 42_000;
    public const HEARTBEATS_WITH_TCP_COMPRESSION = 54_000;
    public const REPLICATION_BASE_LINE = 31;
    public const REPLICATION_ATTACHMENT_MISSING = 40_300;
    public const REPLICATION_ATTACHMENT_MISSING_VERSION41 = 41_300;
    public const REPLICATION_WITH_PULL_OPTION = 42_300;
    public const REPLICATION_WITH_TIME_SERIES = 50_000;
    public const REPLICATION_WITH_DEDUPLICATED_ATTACHMENTS = 53_001;
    public const REPLICATION_WITH_REVISION_TOMBSTONES = 60_000;
    public const REPLICATION_WITH_REMOTE_ATTACHMENTS = 72_000;
    public const REPLICATION_WITH_TIME_SERIES_DOCUMENT_CHANGE_VECTOR = 72_001;
    public const TCP_CONNECTIONS_WITH_COMPRESSION = 53_000;
    public const SUBSCRIPTION_BASE_LINE = 40;
    public const SUBSCRIPTION_INCLUDES = 41_400;
    public const SUBSCRIPTION_COUNTER_INCLUDES = 50_000;
    public const SUBSCRIPTION_TIME_SERIES_INCLUDES = 51_000;
    public const TEST_CONNECTION_BASE_LINE = 50;

    public const CLUSTER_TCP_VERSION = self::CLUSTER_WITH_TCP_COMPRESSION;
    public const HEARTBEATS_TCP_VERSION = self::HEARTBEATS_WITH_TCP_COMPRESSION;
    public const REPLICATION_TCP_VERSION = self::REPLICATION_WITH_TIME_SERIES_DOCUMENT_CHANGE_VECTOR;
    public const SUBSCRIPTION_TCP_VERSION = self::TCP_CONNECTIONS_WITH_COMPRESSION;
    public const TEST_CONNECTION_TCP_VERSION = self::TEST_CONNECTION_BASE_LINE;

    private const OPERATIONS_TO_SUPPORTED_PROTOCOL_VERSIONS = [
        'Ping' => [self::PING_BASE_LINE],
        'None' => [self::NONE_BASE_LINE],
        'Drop' => [self::DROP_BASE_LINE],
        'Subscription' => [
            self::TCP_CONNECTIONS_WITH_COMPRESSION,
            self::SUBSCRIPTION_TIME_SERIES_INCLUDES,
            self::SUBSCRIPTION_COUNTER_INCLUDES,
            self::SUBSCRIPTION_INCLUDES,
            self::SUBSCRIPTION_BASE_LINE,
        ],
        'Replication' => [
            self::REPLICATION_WITH_TIME_SERIES_DOCUMENT_CHANGE_VECTOR,
            self::REPLICATION_WITH_REMOTE_ATTACHMENTS,
            self::REPLICATION_WITH_REVISION_TOMBSTONES,
            self::REPLICATION_WITH_DEDUPLICATED_ATTACHMENTS,
            self::TCP_CONNECTIONS_WITH_COMPRESSION,
            self::REPLICATION_WITH_TIME_SERIES,
            self::REPLICATION_WITH_PULL_OPTION,
            self::REPLICATION_ATTACHMENT_MISSING_VERSION41,
            self::REPLICATION_ATTACHMENT_MISSING,
            self::REPLICATION_BASE_LINE,
        ],
        'Cluster' => [
            self::CLUSTER_WITH_TCP_COMPRESSION,
            self::CLUSTER_WITH_MULTI_TREE,
            self::CLUSTER_BASE_LINE,
        ],
        'Heartbeats' => [
            self::HEARTBEATS_WITH_TCP_COMPRESSION,
            self::HEARTBEATS_42000,
            self::HEARTBEATS_41200,
            self::HEARTBEATS_BASE_LINE,
        ],
        'TestConnection' => [self::TEST_CONNECTION_BASE_LINE],
    ];

    private ?string $databaseName = null;
    private ?string $sourceNodeTag = null;
    private ?string $serverId = null;
    private ?OperationTypes $operation = null;
    private int $operationVersion = 0;
    private ?string $info = null;
    private ?AuthorizationInfo $authorizeInfo = null;
    private ?LicensedFeatures $licensedFeatures = null;

    /**
     * @param int|null $current set to the closest version this client supports
     */
    public static function operationVersionSupported(OperationTypes $operationType, int $version, ?int &$current): SupportedStatus
    {
        $current = -1;

        $supportedProtocols = self::OPERATIONS_TO_SUPPORTED_PROTOCOL_VERSIONS[$operationType->getValue()] ?? null;
        if ($supportedProtocols === null) {
            throw new IllegalArgumentException("This is a bug. Probably you forgot to add '" . $operationType
                . "' operation to the OPERATIONS_TO_SUPPORTED_PROTOCOL_VERSIONS map.");
        }

        foreach ($supportedProtocols as $supported) {
            $current = $supported;

            if ($current == $version) {
                return SupportedStatus::supported();
            }

            if ($current < $version) {
                return SupportedStatus::notSupported();
            }
        }

        return SupportedStatus::outOfRange();
    }

    public static function getOperationTcpVersion(OperationTypes $operationType, int $index = 0): int
    {
        if ($operationType->isPing() || $operationType->isNone()) {
            return -1;
        }

        if ($operationType->isDrop()) {
            return -2;
        }

        $versions = self::OPERATIONS_TO_SUPPORTED_PROTOCOL_VERSIONS[$operationType->getValue()] ?? null;
        if ($versions === null) {
            throw new IllegalArgumentException("Invalid operation type: " . $operationType);
        }

        return $versions[$index];
    }

    public static function getSupportedFeaturesFor(OperationTypes $type, int $protocolVersion): SupportedFeatures
    {
        $features = match (true) {
            $type->isPing() && $protocolVersion == self::PING_BASE_LINE => SupportedFeatures::forPing($protocolVersion),
            $type->isNone() && $protocolVersion == self::NONE_BASE_LINE => SupportedFeatures::forNone($protocolVersion),
            $type->isDrop() && $protocolVersion == self::DROP_BASE_LINE => SupportedFeatures::forDrop($protocolVersion),
            $type->isSubscription() => self::subscriptionFeatures($protocolVersion),
            default => null,
        };

        if ($features === null) {
            throw new IllegalArgumentException($type . " in protocol " . $protocolVersion . " was not found in the features set.");
        }

        return $features;
    }

    private static function subscriptionFeatures(int $protocolVersion): ?SupportedFeatures
    {
        $subscription = match ($protocolVersion) {
            self::SUBSCRIPTION_BASE_LINE => new SubscriptionFeatures(),
            self::SUBSCRIPTION_INCLUDES => new SubscriptionFeatures(true),
            self::SUBSCRIPTION_COUNTER_INCLUDES => new SubscriptionFeatures(true, true),
            self::SUBSCRIPTION_TIME_SERIES_INCLUDES, self::TCP_CONNECTIONS_WITH_COMPRESSION => new SubscriptionFeatures(true, true, true),
            default => null,
        };

        if ($subscription === null) {
            return null;
        }

        return SupportedFeatures::forSubscription(
            $protocolVersion,
            $subscription,
            $protocolVersion == self::TCP_CONNECTIONS_WITH_COMPRESSION
        );
    }

    public function getDatabaseName(): ?string
    {
        return $this->databaseName;
    }

    public function setDatabaseName(?string $databaseName): void
    {
        $this->databaseName = $databaseName;
    }

    public function getSourceNodeTag(): ?string
    {
        return $this->sourceNodeTag;
    }

    public function setSourceNodeTag(?string $sourceNodeTag): void
    {
        $this->sourceNodeTag = $sourceNodeTag;
    }

    public function getServerId(): ?string
    {
        return $this->serverId;
    }

    public function setServerId(?string $serverId): void
    {
        $this->serverId = $serverId;
    }

    public function getOperation(): ?OperationTypes
    {
        return $this->operation;
    }

    public function setOperation(?OperationTypes $operation): void
    {
        $this->operation = $operation;
    }

    public function getOperationVersion(): int
    {
        return $this->operationVersion;
    }

    public function setOperationVersion(int $operationVersion): void
    {
        $this->operationVersion = $operationVersion;
    }

    public function getInfo(): ?string
    {
        return $this->info;
    }

    public function setInfo(?string $info): void
    {
        $this->info = $info;
    }

    public function getAuthorizeInfo(): ?AuthorizationInfo
    {
        return $this->authorizeInfo;
    }

    public function setAuthorizeInfo(?AuthorizationInfo $authorizeInfo): void
    {
        $this->authorizeInfo = $authorizeInfo;
    }

    public function getLicensedFeatures(): ?LicensedFeatures
    {
        return $this->licensedFeatures;
    }

    public function setLicensedFeatures(?LicensedFeatures $licensedFeatures): void
    {
        $this->licensedFeatures = $licensedFeatures;
    }

    public function toJson(): array
    {
        return [
            'DatabaseName' => $this->databaseName,
            'Operation' => $this->operation?->getValue(),
            'SourceNodeTag' => $this->sourceNodeTag,
            'OperationVersion' => $this->operationVersion,
            'Info' => $this->info,
            'AuthorizeInfo' => $this->authorizeInfo?->toJson(),
            'ServerId' => $this->serverId,
            'LicensedFeatures' => $this->licensedFeatures?->toJson(),
        ];
    }
}
