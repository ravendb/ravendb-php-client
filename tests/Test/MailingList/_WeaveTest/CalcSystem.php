<?php

namespace tests\RavenDB\Test\MailingList\_WeaveTest;

class CalcSystem
{
    private ?string $id = null;
    private ?int $clientID = null;
    private ?int $systemID = null;
    private ?int $instanceID = null;
    private ?string $server = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getClientID(): ?int
    {
        return $this->clientID;
    }

    public function setClientID(?int $clientID): void
    {
        $this->clientID = $clientID;
    }

    public function getSystemID(): ?int
    {
        return $this->systemID;
    }

    public function setSystemID(?int $systemID): void
    {
        $this->systemID = $systemID;
    }

    public function getInstanceID(): ?int
    {
        return $this->instanceID;
    }

    public function setInstanceID(?int $instanceID): void
    {
        $this->instanceID = $instanceID;
    }

    public function getServer(): ?string
    {
        return $this->server;
    }

    public function setServer(?string $server): void
    {
        $this->server = $server;
    }
}
