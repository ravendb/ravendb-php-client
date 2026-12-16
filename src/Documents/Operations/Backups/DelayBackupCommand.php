<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\Duration;

class DelayBackupCommand extends VoidRavenCommand
{
    private int $taskId;
    private Duration $duration;

    public function __construct(int $taskId, Duration $duration)
    {
        parent::__construct();

        $this->taskId = $taskId;
        $this->duration = $duration;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/backup-task/delay?taskId=" . $this->taskId
            . "&duration=" . rawurlencode($this->duration->format())
            . "&database=" . rawurlencode($serverNode->getDatabase());
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);
    }
}
