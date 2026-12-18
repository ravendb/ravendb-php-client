<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Primitives\EventArgs;

class OnReconnect extends EventArgs
{
    private static ?OnReconnect $instance = null;

    public static function instance(): OnReconnect
    {
        return self::$instance ??= new OnReconnect();
    }
}
