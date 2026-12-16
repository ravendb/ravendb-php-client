<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Replication\ReplicationNode;
use RavenDB\Documents\Replication\ReplicationType;
use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class PullReplicationAsSink extends ExternalReplicationBase
{
    #[SerializedName("Mode")]
    private ?PullReplicationMode $mode = null;

    #[SerializedName("AllowedHubToSinkPaths")]
    private ?array $allowedHubToSinkPaths = null;

    #[SerializedName("AllowedSinkToHubPaths")]
    private ?array $allowedSinkToHubPaths = null;

    #[SerializedName("CertificateWithPrivateKey")]
    private ?string $certificateWithPrivateKey = null;

    #[SerializedName("CertificatePassword")]
    private ?string $certificatePassword = null;

    #[SerializedName("AccessName")]
    private ?string $accessName = null;

    #[SerializedName("HubName")]
    private ?string $hubName = null;

    public function __construct(?string $database = null, ?string $connectionStringName = null, ?string $hubName = null)
    {
        parent::__construct($database, $connectionStringName);

        $this->mode = PullReplicationMode::hubToSink();
        $this->hubName = $hubName;
    }

    public function getReplicationType(): ReplicationType
    {
        return ReplicationType::pullAsSink();
    }

    public function getMode(): ?PullReplicationMode
    {
        return $this->mode;
    }

    public function setMode(?PullReplicationMode $mode): void
    {
        $this->mode = $mode;
    }

    public function getAllowedHubToSinkPaths(): ?array
    {
        return $this->allowedHubToSinkPaths;
    }

    public function setAllowedHubToSinkPaths(?array $allowedHubToSinkPaths): void
    {
        $this->allowedHubToSinkPaths = $allowedHubToSinkPaths;
    }

    public function getAllowedSinkToHubPaths(): ?array
    {
        return $this->allowedSinkToHubPaths;
    }

    public function setAllowedSinkToHubPaths(?array $allowedSinkToHubPaths): void
    {
        $this->allowedSinkToHubPaths = $allowedSinkToHubPaths;
    }

    public function getCertificateWithPrivateKey(): ?string
    {
        return $this->certificateWithPrivateKey;
    }

    public function setCertificateWithPrivateKey(?string $certificateWithPrivateKey): void
    {
        $this->certificateWithPrivateKey = $certificateWithPrivateKey;
    }

    public function getCertificatePassword(): ?string
    {
        return $this->certificatePassword;
    }

    public function setCertificatePassword(?string $certificatePassword): void
    {
        $this->certificatePassword = $certificatePassword;
    }

    public function getAccessName(): ?string
    {
        return $this->accessName;
    }

    public function setAccessName(?string $accessName): void
    {
        $this->accessName = $accessName;
    }

    public function getHubName(): ?string
    {
        return $this->hubName;
    }

    public function setHubName(?string $hubName): void
    {
        $this->hubName = $hubName;
    }

    public function isEqualTo(ReplicationNode $other): bool
    {
        if (!$other instanceof PullReplicationAsSink) {
            return false;
        }

        return parent::isEqualTo($other)
            && $this->mode?->getValue() === $other->mode?->getValue()
            && $this->hubName === $other->hubName
            && $this->certificatePassword === $other->certificatePassword
            && $this->certificateWithPrivateKey === $other->certificateWithPrivateKey
            && self::allowedPathsEqual($this->allowedHubToSinkPaths, $other->allowedHubToSinkPaths)
            && self::allowedPathsEqual($this->allowedSinkToHubPaths, $other->allowedSinkToHubPaths);
    }

    private static function allowedPathsEqual(?array $left, ?array $right): bool
    {
        $left = $left ?? [];
        $right = $right ?? [];
        sort($left, SORT_STRING);
        sort($right, SORT_STRING);

        return $left === $right;
    }

    public function toJson(): array
    {
        if (empty($this->hubName)) {
            throw new IllegalArgumentException("HubName must be not empty");
        }

        $json = parent::toJson();
        $json['Mode'] = $this->mode?->getValue();
        $json['HubName'] = $this->hubName;
        $json['CertificateWithPrivateKey'] = $this->certificateWithPrivateKey;
        $json['CertificatePassword'] = $this->certificatePassword;
        $json['AllowedHubToSinkPaths'] = $this->allowedHubToSinkPaths;
        $json['AllowedSinkToHubPaths'] = $this->allowedSinkToHubPaths;
        $json['AccessName'] = $this->accessName;

        return $json;
    }

    public function toAuditJson(): array
    {
        $json = parent::toAuditJson();
        unset($json['CertificateWithPrivateKey'], $json['CertificatePassword']);

        return $json;
    }

    public function __toString(): string
    {
        $str = "Replication Sink " . $this->fromString() . ". "
            . "Hub Task Name: '" . $this->hubName . "', "
            . "Connection String: '" . $this->getConnectionStringName() . "', "
            . "Mode: '" . $this->mode . "'";

        if (!empty($this->accessName)) {
            $str .= ", Access Name: '" . $this->accessName . "'";
        }

        return $str;
    }

    public function getDefaultTaskName(): string
    {
        return $this->__toString();
    }

    public function hasPrivateKey(): bool
    {
        $certificates = [];
        $bytes = base64_decode($this->certificateWithPrivateKey ?? '', true);

        return $bytes !== false
            && openssl_pkcs12_read($bytes, $certificates, $this->certificatePassword ?? '')
            && !empty($certificates['pkey']);
    }
}
