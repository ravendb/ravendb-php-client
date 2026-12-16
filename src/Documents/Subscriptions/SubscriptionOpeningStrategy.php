<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Type\ValueObjectInterface;

class SubscriptionOpeningStrategy implements ValueObjectInterface
{
    private const OPEN_IF_FREE = 'OpenIfFree';
    private const TAKE_OVER = 'TakeOver';
    private const WAIT_FOR_FREE = 'WaitForFree';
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

    public function isOpenIfFree(): bool
    {
        return $this->value == self::OPEN_IF_FREE;
    }

    public static function openIfFree(): SubscriptionOpeningStrategy
    {
        return new SubscriptionOpeningStrategy(self::OPEN_IF_FREE);
    }

    public function isTakeOver(): bool
    {
        return $this->value == self::TAKE_OVER;
    }

    public static function takeOver(): SubscriptionOpeningStrategy
    {
        return new SubscriptionOpeningStrategy(self::TAKE_OVER);
    }

    public function isWaitForFree(): bool
    {
        return $this->value == self::WAIT_FOR_FREE;
    }

    public static function waitForFree(): SubscriptionOpeningStrategy
    {
        return new SubscriptionOpeningStrategy(self::WAIT_FOR_FREE);
    }

    public function isConcurrent(): bool
    {
        return $this->value == self::CONCURRENT;
    }

    public static function concurrent(): SubscriptionOpeningStrategy
    {
        return new SubscriptionOpeningStrategy(self::CONCURRENT);
    }
}
