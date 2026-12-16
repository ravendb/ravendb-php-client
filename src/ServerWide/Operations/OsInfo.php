<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OsInfo
{
    #[SerializedName("Type")]
    private ?OSType $type = null;

    #[SerializedName("FullName")]
    private ?string $fullName = null;

    #[SerializedName("Version")]
    private ?string $version = null;

    #[SerializedName("BuildVersion")]
    private ?string $buildVersion = null;

    #[SerializedName("Is64Bit")]
    private ?bool $is64Bit = null;

    public function getType(): ?OSType
    {
        return $this->type;
    }

    public function setType(?OSType $type): void
    {
        $this->type = $type;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): void
    {
        $this->fullName = $fullName;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(?string $version): void
    {
        $this->version = $version;
    }

    public function getBuildVersion(): ?string
    {
        return $this->buildVersion;
    }

    public function setBuildVersion(?string $buildVersion): void
    {
        $this->buildVersion = $buildVersion;
    }

    public function is64Bit(): ?bool
    {
        return $this->is64Bit;
    }

    public function setIs64Bit(?bool $is64Bit): void
    {
        $this->is64Bit = $is64Bit;
    }
}
