<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Type\ValueObjectInterface;

class Origin implements ValueObjectInterface
{
    private const AFRICA = 'Africa';
    private const UNITED_STATES = 'UnitedStates';

    private string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function africa(): Origin
    {
        return new Origin(self::AFRICA);
    }

    public static function unitedStates(): Origin
    {
        return new Origin(self::UNITED_STATES);
    }
}
