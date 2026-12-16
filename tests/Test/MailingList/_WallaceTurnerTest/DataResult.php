<?php

namespace tests\RavenDB\Test\MailingList\_WallaceTurnerTest;

use DateTime;

class DataResult
{
    private ?string $id = null;
    private ?string $address = null;
    private ?string $price = null;
    private ?string $url = null;
    private ?string $siteId = null;
    private ?string $source = null;
    private ?DateTime $createdOn = null;
    private ?DateTime $lastUpdated = null;
    private ?DateTime $lastModified = null;
    private ?string $state = null;
    private ?string $postcode = null;
    private ?string $lowerIndicativePrice = null;
    private ?string $upperIndicativePrice = null;
    private ?string $suburb = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): void
    {
        $this->price = $price;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getSiteId(): ?string
    {
        return $this->siteId;
    }

    public function setSiteId(?string $siteId): void
    {
        $this->siteId = $siteId;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

    public function getCreatedOn(): ?DateTime
    {
        return $this->createdOn;
    }

    public function setCreatedOn(?DateTime $createdOn): void
    {
        $this->createdOn = $createdOn;
    }

    public function getLastUpdated(): ?DateTime
    {
        return $this->lastUpdated;
    }

    public function setLastUpdated(?DateTime $lastUpdated): void
    {
        $this->lastUpdated = $lastUpdated;
    }

    public function getLastModified(): ?DateTime
    {
        return $this->lastModified;
    }

    public function setLastModified(?DateTime $lastModified): void
    {
        $this->lastModified = $lastModified;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): void
    {
        $this->state = $state;
    }

    public function getPostcode(): ?string
    {
        return $this->postcode;
    }

    public function setPostcode(?string $postcode): void
    {
        $this->postcode = $postcode;
    }

    public function getLowerIndicativePrice(): ?string
    {
        return $this->lowerIndicativePrice;
    }

    public function setLowerIndicativePrice(?string $lowerIndicativePrice): void
    {
        $this->lowerIndicativePrice = $lowerIndicativePrice;
    }

    public function getUpperIndicativePrice(): ?string
    {
        return $this->upperIndicativePrice;
    }

    public function setUpperIndicativePrice(?string $upperIndicativePrice): void
    {
        $this->upperIndicativePrice = $upperIndicativePrice;
    }

    public function getSuburb(): ?string
    {
        return $this->suburb;
    }

    public function setSuburb(?string $suburb): void
    {
        $this->suburb = $suburb;
    }
}
