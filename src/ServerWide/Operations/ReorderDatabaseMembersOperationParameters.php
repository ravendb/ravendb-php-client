<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\StringList;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ReorderDatabaseMembersOperationParameters
{
    #[SerializedName("MembersOrder")]
    private ?StringList $membersOrder = null;

    #[SerializedName("Fixed")]
    private bool $fixed = false;

    public function getMembersOrder(): ?StringList
    {
        return $this->membersOrder;
    }

    public function setMembersOrder(?StringList $membersOrder): void
    {
        $this->membersOrder = $membersOrder;
    }

    public function isFixed(): bool
    {
        return $this->fixed;
    }

    public function setFixed(bool $fixed): void
    {
        $this->fixed = $fixed;
    }
}
