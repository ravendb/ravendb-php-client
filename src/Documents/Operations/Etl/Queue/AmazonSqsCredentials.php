<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AmazonSqsCredentials
{
    #[SerializedName("AccessKey")]
    private ?string $accessKey = null;

    #[SerializedName("SecretKey")]
    private ?string $secretKey = null;

    #[SerializedName("RegionName")]
    private ?string $regionName = null;

    public function getAccessKey(): ?string
    {
        return $this->accessKey;
    }

    public function setAccessKey(?string $accessKey): void
    {
        $this->accessKey = $accessKey;
    }

    public function getSecretKey(): ?string
    {
        return $this->secretKey;
    }

    public function setSecretKey(?string $secretKey): void
    {
        $this->secretKey = $secretKey;
    }

    public function getRegionName(): ?string
    {
        return $this->regionName;
    }

    public function setRegionName(?string $regionName): void
    {
        $this->regionName = $regionName;
    }
}
