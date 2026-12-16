<?php

namespace RavenDB\Documents\Operations\Replication;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class DetailedReplicationHubAccess
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Thumbprint")]
    private ?string $thumbprint = null;

    #[SerializedName("Certificate")]
    private ?string $certificate = null;

    #[SerializedName("NotBefore")]
    private ?DateTimeInterface $notBefore = null;

    #[SerializedName("NotAfter")]
    private ?DateTimeInterface $notAfter = null;

    #[SerializedName("Subject")]
    private ?string $subject = null;

    #[SerializedName("Issuer")]
    private ?string $issuer = null;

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

    public function getThumbprint(): ?string
    {
        return $this->thumbprint;
    }

    public function setThumbprint(?string $thumbprint): void
    {
        $this->thumbprint = $thumbprint;
    }

    public function getCertificate(): ?string
    {
        return $this->certificate;
    }

    public function setCertificate(?string $certificate): void
    {
        $this->certificate = $certificate;
    }

    public function getNotBefore(): ?DateTimeInterface
    {
        return $this->notBefore;
    }

    public function setNotBefore(?DateTimeInterface $notBefore): void
    {
        $this->notBefore = $notBefore;
    }

    public function getNotAfter(): ?DateTimeInterface
    {
        return $this->notAfter;
    }

    public function setNotAfter(?DateTimeInterface $notAfter): void
    {
        $this->notAfter = $notAfter;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): void
    {
        $this->subject = $subject;
    }

    public function getIssuer(): ?string
    {
        return $this->issuer;
    }

    public function setIssuer(?string $issuer): void
    {
        $this->issuer = $issuer;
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
}
