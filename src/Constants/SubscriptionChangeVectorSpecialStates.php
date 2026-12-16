<?php

namespace RavenDB\Constants;

use RavenDB\Type\ValueObjectInterface;

class SubscriptionChangeVectorSpecialStates implements ValueObjectInterface
{
    private const DO_NOT_CHANGE = 'DoNotChange';
    private const LAST_DOCUMENT = 'LastDocument';
    private const BEGINNING_OF_TIME = 'BeginningOfTime';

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

    public function isDoNotChange(): bool
    {
        return $this->value == self::DO_NOT_CHANGE;
    }

    public static function doNotChange(): SubscriptionChangeVectorSpecialStates
    {
        return new SubscriptionChangeVectorSpecialStates(self::DO_NOT_CHANGE);
    }

    public function isLastDocument(): bool
    {
        return $this->value == self::LAST_DOCUMENT;
    }

    public static function lastDocument(): SubscriptionChangeVectorSpecialStates
    {
        return new SubscriptionChangeVectorSpecialStates(self::LAST_DOCUMENT);
    }

    public function isBeginningOfTime(): bool
    {
        return $this->value == self::BEGINNING_OF_TIME;
    }

    public static function beginningOfTime(): SubscriptionChangeVectorSpecialStates
    {
        return new SubscriptionChangeVectorSpecialStates(self::BEGINNING_OF_TIME);
    }
}
