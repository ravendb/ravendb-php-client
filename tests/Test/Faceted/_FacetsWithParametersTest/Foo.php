<?php

namespace tests\RavenDB\Test\Faceted\_FacetsWithParametersTest;

use DateTime;

class Foo
{
    private ?DateTime $dateIn = null;
    private ?DateTime $dateIn2 = null;
    private int $age = 0;
    private int $longValue = 0;
    private float $floatValue = 0;
    private float $doubleValue = 0;
    private float $decimalValue = 0;

    public function getDateIn(): ?DateTime
    {
        return $this->dateIn;
    }

    public function setDateIn(?DateTime $dateIn): void
    {
        $this->dateIn = $dateIn;
    }

    public function getDateIn2(): ?DateTime
    {
        return $this->dateIn2;
    }

    public function setDateIn2(?DateTime $dateIn2): void
    {
        $this->dateIn2 = $dateIn2;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    public function getLongValue(): int
    {
        return $this->longValue;
    }

    public function setLongValue(int $longValue): void
    {
        $this->longValue = $longValue;
    }

    public function getFloatValue(): float
    {
        return $this->floatValue;
    }

    public function setFloatValue(float $floatValue): void
    {
        $this->floatValue = $floatValue;
    }

    public function getDoubleValue(): float
    {
        return $this->doubleValue;
    }

    public function setDoubleValue(float $doubleValue): void
    {
        $this->doubleValue = $doubleValue;
    }

    public function getDecimalValue(): float
    {
        return $this->decimalValue;
    }

    public function setDecimalValue(float $decimalValue): void
    {
        $this->decimalValue = $decimalValue;
    }
}
