<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Operations\OperationIdResult;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class StartBackupCommand extends RavenCommand
{
    private ?bool $isFullBackup;
    private int $taskId;
    private ?int $operationId;

    public function __construct(?bool $isFullBackup, int $taskId, ?int $operationId = null)
    {
        parent::__construct(OperationIdResult::class);

        $this->isFullBackup = $isFullBackup;
        $this->taskId = $taskId;
        $this->operationId = $operationId;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/backup/database?taskId=" . $this->taskId;

        if ($this->isFullBackup !== null) {
            $url .= "&isFullBackup=" . ($this->isFullBackup ? "true" : "false");
        }

        if ($this->operationId !== null) {
            $url .= "&operationId=" . $this->operationId;
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response === null) {
            self::throwInvalidResponse();
        }

        $this->result = StartBackupOperationResult::toOperationIdResult($this->getMapper(), $response);
    }
}
