<?php

namespace tests\RavenDB\Test\MailingList\_SubObjectPropertyTest;

class AdminData
{
    private ?string $name = null;
    private ?string $groupName = null;
    private ?SiteStatus $status = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getGroupName(): ?string
    {
        return $this->groupName;
    }

    public function setGroupName(?string $groupName): void
    {
        $this->groupName = $groupName;
    }

    public function getStatus(): ?SiteStatus
    {
        return $this->status;
    }

    public function setStatus(?SiteStatus $status): void
    {
        $this->status = $status;
    }
}
