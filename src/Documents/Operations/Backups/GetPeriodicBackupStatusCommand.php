<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetPeriodicBackupStatusCommand extends RavenCommand
{
    private int $taskId;

    public function __construct(int $taskId)
    {
        parent::__construct(GetPeriodicBackupStatusOperationResult::class);

        $this->taskId = $taskId;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/periodic-backup/status?name=" . rawurlencode($serverNode->getDatabase()) . "&taskId=" . $this->taskId;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response === null) {
            self::throwInvalidResponse();
        }

        /** @var GetPeriodicBackupStatusOperationResult $result */
        $result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
        if ($result->isSharded()) {
            throw new IllegalStateException(
                "Database is sharded, can't use GetPeriodicBackupStatusOperation, use GetShardedPeriodicBackupStatusOperation instead"
            );
        }

        $this->result = $result;
    }
}
