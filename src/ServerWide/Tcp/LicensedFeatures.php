<?php

namespace RavenDB\ServerWide\Tcp;

class LicensedFeatures
{
    private bool $dataCompression = false;

    public function __construct(bool $dataCompression = false)
    {
        $this->dataCompression = $dataCompression;
    }

    public static function fromArray(?array $json): ?LicensedFeatures
    {
        return $json === null ? null : new LicensedFeatures($json['DataCompression'] ?? false);
    }

    public function isDataCompression(): bool
    {
        return $this->dataCompression;
    }

    public function setDataCompression(bool $dataCompression): void
    {
        $this->dataCompression = $dataCompression;
    }

    public function toJson(): array
    {
        return ['DataCompression' => $this->dataCompression];
    }
}
