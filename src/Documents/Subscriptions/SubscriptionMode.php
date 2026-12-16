<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Type\ValueObjectInterface;

class SubscriptionMode implements ValueObjectInterface
{
    private const NONE = 'None';
    private const SINGLE = 'Single';
    private const CONCURRENT = 'Concurrent';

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

    public function isNone(): bool
    {
        return $this->value == self::NONE;
    }

    public static function none(): SubscriptionMode
    {
        return new SubscriptionMode(self::NONE);
    }

    public function isSingle(): bool
    {
        return $this->value == self::SINGLE;
    }

    public static function single(): SubscriptionMode
    {
        return new SubscriptionMode(self::SINGLE);
    }

    public function isConcurrent(): bool
    {
        return $this->value == self::CONCURRENT;
    }

    public static function concurrent(): SubscriptionMode
    {
        return new SubscriptionMode(self::CONCURRENT);
    }
}
