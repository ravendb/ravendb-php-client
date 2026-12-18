<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Documents\Operations\CdcSink\CdcColumnType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkSourceColumn
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("NativeType")]
    private ?string $nativeType = null;

    #[SerializedName("SuggestedType")]
    private ?CdcColumnType $suggestedType = null;

    #[SerializedName("IsPrimaryKey")]
    private bool $isPrimaryKey = false;

    #[SerializedName("IsCdcCapturable")]
    private bool $isCdcCapturable = false;

    #[SerializedName("UnsupportedReason")]
    private ?string $unsupportedReason = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getNativeType(): ?string
    {
        return $this->nativeType;
    }

    public function setNativeType(?string $nativeType): void
    {
        $this->nativeType = $nativeType;
    }

    public function getSuggestedType(): ?CdcColumnType
    {
        return $this->suggestedType;
    }

    public function setSuggestedType(?CdcColumnType $suggestedType): void
    {
        $this->suggestedType = $suggestedType;
    }

    public function isPrimaryKey(): bool
    {
        return $this->isPrimaryKey;
    }

    public function setIsPrimaryKey(bool $isPrimaryKey): void
    {
        $this->isPrimaryKey = $isPrimaryKey;
    }

    public function isCdcCapturable(): bool
    {
        return $this->isCdcCapturable;
    }

    public function setIsCdcCapturable(bool $isCdcCapturable): void
    {
        $this->isCdcCapturable = $isCdcCapturable;
    }

    public function getUnsupportedReason(): ?string
    {
        return $this->unsupportedReason;
    }

    public function setUnsupportedReason(?string $unsupportedReason): void
    {
        $this->unsupportedReason = $unsupportedReason;
    }
}
