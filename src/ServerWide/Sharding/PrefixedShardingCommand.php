<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

abstract class PrefixedShardingCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private PrefixedShardingSetting $setting;

    public function __construct(PrefixedShardingSetting $setting)
    {
        parent::__construct();

        $this->setting = $setting;
    }

    abstract protected function getMethod(): string;

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/sharding/prefixed";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->setting),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), $this->getMethod(), $options);
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
