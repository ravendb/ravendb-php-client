<?php

namespace RavenDB\ServerWide\Operations\TrafficWatch;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class SetTrafficWatchConfigurationCommand extends VoidRavenCommand
{
    private PutTrafficWatchConfigurationParameters $parameters;

    public function __construct(?PutTrafficWatchConfigurationParameters $parameters)
    {
        parent::__construct();

        if ($parameters == null) {
            throw new IllegalArgumentException('Parameters cannot be null');
        }

        $this->parameters = $parameters;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/traffic-watch/configuration";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        // the request serializer writes empty arrays as objects, which the server rejects for list fields
        $body = array_map(fn($value) => $value === [] ? null : $value, $this->getMapper()->normalize($this->parameters));

        $options = [
            'json' => $body,
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }
}
