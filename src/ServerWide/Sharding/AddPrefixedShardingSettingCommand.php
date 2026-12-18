<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Http\HttpRequest;

class AddPrefixedShardingSettingCommand extends PrefixedShardingCommand
{
    protected function getMethod(): string
    {
        return HttpRequest::PUT;
    }
}
