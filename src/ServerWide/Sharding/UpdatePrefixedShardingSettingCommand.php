<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Http\HttpRequest;

class UpdatePrefixedShardingSettingCommand extends PrefixedShardingCommand
{
    protected function getMethod(): string
    {
        return HttpRequest::POST;
    }
}
