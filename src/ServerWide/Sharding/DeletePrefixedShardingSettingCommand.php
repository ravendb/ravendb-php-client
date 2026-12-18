<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Http\HttpRequest;

class DeletePrefixedShardingSettingCommand extends PrefixedShardingCommand
{
    protected function getMethod(): string
    {
        return HttpRequest::DELETE;
    }
}
