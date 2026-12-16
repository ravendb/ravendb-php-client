<?php

namespace RavenDB\Documents\Operations\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationHubAccess
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("CertificateBase64")]
    private ?string $certificateBase64 = null;

    #[SerializedName("AllowedHubToSinkPaths")]
    private ?array $allowedHubToSinkPaths = null;

    #[SerializedName("AllowedSinkToHubPaths")]
    private ?array $allowedSinkToHubPaths = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getCertificateBase64(): ?string
    {
        return $this->certificateBase64;
    }

    public function setCertificateBase64(?string $certificateBase64): void
    {
        $this->certificateBase64 = $certificateBase64;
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

    public function toJson(): array
    {
        return [
            'Name' => $this->name,
            'AllowedHubToSinkPaths' => $this->allowedHubToSinkPaths,
            'AllowedSinkToHubPaths' => $this->allowedSinkToHubPaths,
            'CertificateBase64' => $this->certificateBase64,
        ];
    }
}
