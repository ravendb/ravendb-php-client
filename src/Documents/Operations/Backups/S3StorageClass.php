<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class S3StorageClass implements ValueObjectInterface
{
    private const DEEP_ARCHIVE = 'DeepArchive';
    private const GLACIER = 'Glacier';
    private const GLACIER_INSTANT_RETRIEVAL = 'GlacierInstantRetrieval';
    private const INTELLIGENT_TIERING = 'IntelligentTiering';
    private const ONE_ZONE_INFREQUENT_ACCESS = 'OneZoneInfrequentAccess';
    private const REDUCED_REDUNDANCY = 'ReducedRedundancy';
    private const STANDARD = 'Standard';
    private const STANDARD_INFREQUENT_ACCESS = 'StandardInfrequentAccess';
    private const EXPRESS_ONE_ZONE = 'ExpressOneZone';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isDeepArchive(): bool
    {
        return $this->value == self::DEEP_ARCHIVE;
    }

    public static function deepArchive(): S3StorageClass
    {
        return new S3StorageClass(self::DEEP_ARCHIVE);
    }

    public function isGlacier(): bool
    {
        return $this->value == self::GLACIER;
    }

    public static function glacier(): S3StorageClass
    {
        return new S3StorageClass(self::GLACIER);
    }

    public function isGlacierInstantRetrieval(): bool
    {
        return $this->value == self::GLACIER_INSTANT_RETRIEVAL;
    }

    public static function glacierInstantRetrieval(): S3StorageClass
    {
        return new S3StorageClass(self::GLACIER_INSTANT_RETRIEVAL);
    }

    public function isIntelligentTiering(): bool
    {
        return $this->value == self::INTELLIGENT_TIERING;
    }

    public static function intelligentTiering(): S3StorageClass
    {
        return new S3StorageClass(self::INTELLIGENT_TIERING);
    }

    public function isOneZoneInfrequentAccess(): bool
    {
        return $this->value == self::ONE_ZONE_INFREQUENT_ACCESS;
    }

    public static function oneZoneInfrequentAccess(): S3StorageClass
    {
        return new S3StorageClass(self::ONE_ZONE_INFREQUENT_ACCESS);
    }

    public function isReducedRedundancy(): bool
    {
        return $this->value == self::REDUCED_REDUNDANCY;
    }

    public static function reducedRedundancy(): S3StorageClass
    {
        return new S3StorageClass(self::REDUCED_REDUNDANCY);
    }

    public function isStandard(): bool
    {
        return $this->value == self::STANDARD;
    }

    public static function standard(): S3StorageClass
    {
        return new S3StorageClass(self::STANDARD);
    }

    public function isStandardInfrequentAccess(): bool
    {
        return $this->value == self::STANDARD_INFREQUENT_ACCESS;
    }

    public static function standardInfrequentAccess(): S3StorageClass
    {
        return new S3StorageClass(self::STANDARD_INFREQUENT_ACCESS);
    }

    public function isExpressOneZone(): bool
    {
        return $this->value == self::EXPRESS_ONE_ZONE;
    }

    public static function expressOneZone(): S3StorageClass
    {
        return new S3StorageClass(self::EXPRESS_ONE_ZONE);
    }
}
