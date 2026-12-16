<?php

namespace RavenDB\Utils;

use RavenDB\ServerWide\Tcp\SupportedFeatures;
use RavenDB\ServerWide\Tcp\TcpJsonStream;

class ConnectSecuredTcpSocketResult
{
    public function __construct(
        public readonly string            $url,
        public readonly TcpJsonStream     $stream,
        public readonly SupportedFeatures $supportedFeatures,
    )
    {
    }
}
