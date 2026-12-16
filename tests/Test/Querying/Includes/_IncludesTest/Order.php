<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

class Order
{
    private ?string $id = null;
    private ?string $number = null;
    private ?string $customerId = null;
    private ?array $supplierIds = null;
    private ?Referral $refferal = null;
    private ?LineItemList $lineItems = null;
    private ?float $totalPrice = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): void
    {
        $this->number = $number;
    }

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function getSupplierIds(): ?array
    {
        return $this->supplierIds;
    }

    public function setSupplierIds(?array $supplierIds): void
    {
        $this->supplierIds = $supplierIds;
    }

    public function getRefferal(): ?Referral
    {
        return $this->refferal;
    }

    public function setRefferal(?Referral $refferal): void
    {
        $this->refferal = $refferal;
    }

    public function getLineItems(): ?LineItemList
    {
        return $this->lineItems;
    }

    public function setLineItems(?LineItemList $lineItems): void
    {
        $this->lineItems = $lineItems;
    }

    public function getTotalPrice(): ?float
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(?float $totalPrice): void
    {
        $this->totalPrice = $totalPrice;
    }
}
