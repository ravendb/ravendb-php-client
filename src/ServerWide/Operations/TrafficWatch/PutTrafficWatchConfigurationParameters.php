<?php

namespace RavenDB\ServerWide\Operations\TrafficWatch;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PutTrafficWatchConfigurationParameters
{
    #[SerializedName("TrafficWatchMode")]
    private ?TrafficWatchMode $trafficWatchMode = null;

    #[SerializedName("Databases")]
    private ?array $databases = null;

    #[SerializedName("StatusCodes")]
    private ?array $statusCodes = null;

    #[SerializedName("MinimumResponseSizeInBytes")]
    private int $minimumResponseSizeInBytes = 0;

    #[SerializedName("MinimumRequestSizeInBytes")]
    private int $minimumRequestSizeInBytes = 0;

    #[SerializedName("MinimumDurationInMs")]
    private int $minimumDurationInMs = 0;

    #[SerializedName("HttpMethods")]
    private ?array $httpMethods = null;

    #[SerializedName("ChangeTypes")]
    private ?array $changeTypes = null;

    #[SerializedName("CertificateThumbprints")]
    private ?array $certificateThumbprints = null;

    #[SerializedName("Persist")]
    private bool $persist = false;

    public function getTrafficWatchMode(): ?TrafficWatchMode
    {
        return $this->trafficWatchMode;
    }

    public function setTrafficWatchMode(?TrafficWatchMode $trafficWatchMode): void
    {
        $this->trafficWatchMode = $trafficWatchMode;
    }

    public function getDatabases(): ?array
    {
        return $this->databases;
    }

    public function setDatabases(?array $databases): void
    {
        $this->databases = $databases;
    }

    public function getStatusCodes(): ?array
    {
        return $this->statusCodes;
    }

    public function setStatusCodes(?array $statusCodes): void
    {
        $this->statusCodes = $statusCodes;
    }

    public function getMinimumResponseSizeInBytes(): int
    {
        return $this->minimumResponseSizeInBytes;
    }

    public function setMinimumResponseSizeInBytes(int $minimumResponseSizeInBytes): void
    {
        $this->minimumResponseSizeInBytes = $minimumResponseSizeInBytes;
    }

    public function getMinimumRequestSizeInBytes(): int
    {
        return $this->minimumRequestSizeInBytes;
    }

    public function setMinimumRequestSizeInBytes(int $minimumRequestSizeInBytes): void
    {
        $this->minimumRequestSizeInBytes = $minimumRequestSizeInBytes;
    }

    public function getMinimumDurationInMs(): int
    {
        return $this->minimumDurationInMs;
    }

    public function setMinimumDurationInMs(int $minimumDurationInMs): void
    {
        $this->minimumDurationInMs = $minimumDurationInMs;
    }

    public function getHttpMethods(): ?array
    {
        return $this->httpMethods;
    }

    public function setHttpMethods(?array $httpMethods): void
    {
        $this->httpMethods = $httpMethods;
    }

    public function getChangeTypes(): ?array
    {
        return $this->changeTypes;
    }

    public function setChangeTypes(?array $changeTypes): void
    {
        $this->changeTypes = $changeTypes;
    }

    public function getCertificateThumbprints(): ?array
    {
        return $this->certificateThumbprints;
    }

    public function setCertificateThumbprints(?array $certificateThumbprints): void
    {
        $this->certificateThumbprints = $certificateThumbprints;
    }

    public function isPersist(): bool
    {
        return $this->persist;
    }

    public function setPersist(bool $persist): void
    {
        $this->persist = $persist;
    }
}
