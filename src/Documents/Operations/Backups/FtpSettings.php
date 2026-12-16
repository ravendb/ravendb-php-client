<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class FtpSettings extends BackupSettings
{
    #[SerializedName("Url")]
    private ?string $url = null;

    #[SerializedName("UserName")]
    private ?string $userName = null;

    #[SerializedName("Password")]
    private ?string $password = null;

    #[SerializedName("CertificateAsBase64")]
    private ?string $certificateAsBase64 = null;

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function setUserName(?string $userName): void
    {
        $this->userName = $userName;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getCertificateAsBase64(): ?string
    {
        return $this->certificateAsBase64;
    }

    public function setCertificateAsBase64(?string $certificateAsBase64): void
    {
        $this->certificateAsBase64 = $certificateAsBase64;
    }
}
