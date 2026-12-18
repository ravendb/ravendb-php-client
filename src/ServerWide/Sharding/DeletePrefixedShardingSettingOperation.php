<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;

class DeletePrefixedShardingSettingOperation implements VoidMaintenanceOperationInterface
{
    private string $prefix;

    public function __construct(?string $prefix)
    {
        if (empty($prefix)) {
            throw new IllegalArgumentException("Prefix cannot be null or empty");
        }

        $this->prefix = $prefix;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new DeletePrefixedShardingSettingCommand(new PrefixedShardingSetting($this->prefix));
    }
}
