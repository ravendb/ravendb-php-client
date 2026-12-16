<?php

namespace tests\RavenDB\Test\Corax\RavenDB_26236Test;

class Document
{
    private ?string $id = null;
    private ?string $name = null;
    private ?int $intValue = null;
    private ?float $doubleValue = null;
    private ?string $toIgnore = "ToIgnore";
    private ?Geo $location = null;

    public static function create(?string $name, ?int $intValue, ?float $doubleValue = null, ?Geo $location = null): Document
    {
        $document = new Document();
        $document->name = $name;
        $document->intValue = $intValue;
        $document->doubleValue = $doubleValue;
        $document->location = $location;
        return $document;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getIntValue(): ?int
    {
        return $this->intValue;
    }

    public function setIntValue(?int $intValue): void
    {
        $this->intValue = $intValue;
    }

    public function getDoubleValue(): ?float
    {
        return $this->doubleValue;
    }

    public function setDoubleValue(?float $doubleValue): void
    {
        $this->doubleValue = $doubleValue;
    }

    public function getToIgnore(): ?string
    {
        return $this->toIgnore;
    }

    public function setToIgnore(?string $toIgnore): void
    {
        $this->toIgnore = $toIgnore;
    }

    public function getLocation(): ?Geo
    {
        return $this->location;
    }

    public function setLocation(?Geo $location): void
    {
        $this->location = $location;
    }
}
