<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;

class UpdatePrefixedShardingSettingOperation implements VoidMaintenanceOperationInterface
{
    private PrefixedShardingSetting $setting;

    public function __construct(?PrefixedShardingSetting $setting)
    {
        if ($setting === null) {
            throw new IllegalArgumentException("Setting cannot be null");
        }

        $this->setting = $setting;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new UpdatePrefixedShardingSettingCommand($this->setting);
    }
}
