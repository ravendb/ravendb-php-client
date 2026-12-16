<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Operations\OperationIdResult;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class BackupCommand extends RavenCommand
{
    private BackupConfiguration $backupConfiguration;
    private ?int $operationId;

    public function __construct(BackupConfiguration $backupConfiguration, ?int $operationId = null)
    {
        parent::__construct(OperationIdResult::class);

        $this->backupConfiguration = $backupConfiguration;
        $this->operationId = $operationId;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/backup?";

        if ($this->operationId !== null) {
            $url .= "&operationId=" . $this->operationId;
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->backupConfiguration),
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

        $this->result = StartBackupOperationResult::toOperationIdResult($this->getMapper(), $response);
    }
}
