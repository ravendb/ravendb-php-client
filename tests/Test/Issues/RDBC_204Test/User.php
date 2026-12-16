<?php

namespace tests\RavenDB\Test\Issues\RDBC_204Test;

class User
{
    private ?int $byte = null;
    private ?int $short = null;
    private ?int $int = null;
    private ?int $uint = null;
    private ?int $long = null;
    private ?int $ulong = null;
    private ?string $guid = null;
    private ?float $decimal = null;
    private ?float $float = null;
    private ?float $double = null;
    private ?bool $bool = null;
    private ?string $string = null;

    public function getByte(): ?int
    {
        return $this->byte;
    }

    public function setByte(?int $byte): void
    {
        $this->byte = $byte;
    }

    public function getShort(): ?int
    {
        return $this->short;
    }

    public function setShort(?int $short): void
    {
        $this->short = $short;
    }

    public function getInt(): ?int
    {
        return $this->int;
    }

    public function setInt(?int $int): void
    {
        $this->int = $int;
    }

    public function getUint(): ?int
    {
        return $this->uint;
    }

    public function setUint(?int $uint): void
    {
        $this->uint = $uint;
    }

    public function getLong(): ?int
    {
        return $this->long;
    }

    public function setLong(?int $long): void
    {
        $this->long = $long;
    }

    public function getUlong(): ?int
    {
        return $this->ulong;
    }

    public function setUlong(?int $ulong): void
    {
        $this->ulong = $ulong;
    }

    public function getGuid(): ?string
    {
        return $this->guid;
    }

    public function setGuid(?string $guid): void
    {
        $this->guid = $guid;
    }

    public function getDecimal(): ?float
    {
        return $this->decimal;
    }

    public function setDecimal(?float $decimal): void
    {
        $this->decimal = $decimal;
    }

    public function getFloat(): ?float
    {
        return $this->float;
    }

    public function setFloat(?float $float): void
    {
        $this->float = $float;
    }

    public function getDouble(): ?float
    {
        return $this->double;
    }

    public function setDouble(?float $double): void
    {
        $this->double = $double;
    }

    public function getBool(): ?bool
    {
        return $this->bool;
    }

    public function setBool(?bool $bool): void
    {
        $this->bool = $bool;
    }

    public function getString(): ?string
    {
        return $this->string;
    }

    public function setString(?string $string): void
    {
        $this->string = $string;
    }
}
