<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8728Test;

class OrderLine
{
    private ?string $product = null;

    public function getProduct(): ?string
    {
        return $this->product;
    }

    public function setProduct(?string $product): void
    {
        $this->product = $product;
    }
}
