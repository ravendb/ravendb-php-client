<?php

namespace tests\RavenDB\Test\Bugs\_CustomizingIndexQueryTest;

class ShipmentItem
{
    private ?string $productId = null;

    public function getProductId(): ?string
    {
        return $this->productId;
    }

    public function setProductId(?string $productId): void
    {
        $this->productId = $productId;
    }
}
