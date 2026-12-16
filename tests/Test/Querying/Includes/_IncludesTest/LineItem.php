<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

class LineItem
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
