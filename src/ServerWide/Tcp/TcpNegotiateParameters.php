<?php

namespace RavenDB\ServerWide\Tcp;

use Closure;

class TcpNegotiateParameters
{
    /**
     * @param Closure(string $destinationUrl): NegotiationResponse $readResponseAndGetVersionCallback
     */
    public function __construct(
        public readonly OperationTypes     $operation,
        public readonly int                $version,
        public readonly ?string            $database,
        public readonly ?string            $destinationUrl,
        public readonly Closure            $readResponseAndGetVersionCallback,
        public readonly ?string            $destinationNodeTag = null,
        public readonly ?string            $destinationServerId = null,
        public readonly ?string            $sourceNodeTag = null,
        public readonly ?AuthorizationInfo $authorizeInfo = null,
        public readonly ?LicensedFeatures  $licensedFeatures = null,
    )
    {
    }
}
