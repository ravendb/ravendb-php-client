<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Http\ResultInterface;
use RavenDB\Type\TypedArray;

class ServerWideBackupConfigurationArray extends TypedArray implements ResultInterface
{
    public function __construct()
    {
        parent::__construct(ServerWideBackupConfiguration::class);
    }
}
