<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\ConnectionStringType;

class GetConnectionStringCommand extends RavenCommand
{
    private ?string $connectionStringName;
    private ConnectionStringType $type;

    public function __construct(?string $connectionStringName = null, ?ConnectionStringType $type = null)
    {
        parent::__construct(GetConnectionStringsResult::class);

        $this->connectionStringName = $connectionStringName;
        $this->type = $type ?? ConnectionStringType::none();
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/connection-strings";

        if ($this->connectionStringName !== null) {
            $url .= "?connectionStringName=" . rawurlencode($this->connectionStringName) . "&type=" . $this->type;
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
