<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Operations\Backups\RestoreBackupConfigurationBase;
use RavenDB\Documents\Operations\OperationIdResult;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class RestoreBackupCommand extends RavenCommand
{
    private RestoreBackupConfigurationBase $restoreConfiguration;

    public function __construct(?RestoreBackupConfigurationBase $restoreConfiguration, ?string $nodeTag = null)
    {
        parent::__construct(OperationIdResult::class);

        if ($restoreConfiguration === null) {
            throw new IllegalArgumentException("RestoreConfiguration cannot be null");
        }

        $this->restoreConfiguration = $restoreConfiguration;
        $this->selectedNodeTag = $nodeTag;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/restore/database";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->restoreConfiguration),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response === null) {
            self::throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
