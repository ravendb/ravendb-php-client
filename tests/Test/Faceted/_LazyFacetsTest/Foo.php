<?php

namespace tests\RavenDB\Test\Faceted\_LazyFacetsTest;

class Foo
{
    private ?string $id = null;
    private ?string $facet1 = null;

    public static function create(string $facet1): Foo
    {
        $foo = new Foo();
        $foo->facet1 = $facet1;
        return $foo;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getFacet1(): ?string
    {
        return $this->facet1;
    }

    public function setFacet1(?string $facet1): void
    {
        $this->facet1 = $facet1;
    }
}
