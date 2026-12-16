<?php

namespace RavenDB\ServerWide\Tcp;

class SupportedFeatures
{
    private int $protocolVersion;
    private bool $dataCompression;
    private bool $ping = false;
    private bool $none = false;
    private bool $drop = false;
    private ?SubscriptionFeatures $subscription = null;

    public function __construct(int $protocolVersion, bool $dataCompression = false)
    {
        $this->protocolVersion = $protocolVersion;
        $this->dataCompression = $dataCompression;
    }

    public static function forPing(int $protocolVersion): SupportedFeatures
    {
        $features = new SupportedFeatures($protocolVersion);
        $features->ping = true;
        return $features;
    }

    public static function forNone(int $protocolVersion): SupportedFeatures
    {
        $features = new SupportedFeatures($protocolVersion);
        $features->none = true;
        return $features;
    }

    public static function forDrop(int $protocolVersion): SupportedFeatures
    {
        $features = new SupportedFeatures($protocolVersion);
        $features->drop = true;
        return $features;
    }

    public static function forSubscription(int $protocolVersion, SubscriptionFeatures $subscription, bool $dataCompression = false): SupportedFeatures
    {
        $features = new SupportedFeatures($protocolVersion, $dataCompression);
        $features->subscription = $subscription;
        return $features;
    }

    public function withDataCompression(bool $dataCompression): SupportedFeatures
    {
        $copy = clone $this;
        $copy->dataCompression = $dataCompression;
        return $copy;
    }

    public function getProtocolVersion(): int
    {
        return $this->protocolVersion;
    }

    public function isDataCompression(): bool
    {
        return $this->dataCompression;
    }

    public function isPing(): bool
    {
        return $this->ping;
    }

    public function isNone(): bool
    {
        return $this->none;
    }

    public function isDrop(): bool
    {
        return $this->drop;
    }

    public function getSubscription(): ?SubscriptionFeatures
    {
        return $this->subscription;
    }
}
