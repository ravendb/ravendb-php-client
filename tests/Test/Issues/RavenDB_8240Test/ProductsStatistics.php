<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8240Test;

class ProductsStatistics
{
    private int|float $totalPrice = 0;
    private int $productsCount = 0;

    public function getTotalPrice(): int|float
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(int|float $totalPrice): void
    {
        $this->totalPrice = $totalPrice;
    }

    public function getProductsCount(): int
    {
        return $this->productsCount;
    }

    public function setProductsCount(int $productsCount): void
    {
        $this->productsCount = $productsCount;
    }
}
