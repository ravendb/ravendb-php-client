<?php

namespace RavenDB\Documents\Operations\Backups\Sharding;

use RavenDB\Documents\Operations\Backups\PeriodicBackupStatus;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetShardedPeriodicBackupStatusCommand extends RavenCommand
{
    private int $taskId;

    public function __construct(int $taskId)
    {
        parent::__construct(GetShardedPeriodicBackupStatusOperationResult::class);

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

        $data = json_decode($response, true);
        if (!($data['IsSharded'] ?? false)) {
            throw new IllegalStateException(
                "Database is not sharded, can't use GetShardedPeriodicBackupStatusOperation, use GetPeriodicBackupStatusOperation instead"
            );
        }

        $statuses = [];
        foreach ($data['Statuses'] ?? [] as $shardNumber => $status) {
            $statuses[$shardNumber] = $this->getMapper()->denormalize($status, PeriodicBackupStatus::class);
        }

        $result = new GetShardedPeriodicBackupStatusOperationResult();
        $result->setSharded(true);
        $result->setStatuses($statuses);

        $this->result = $result;
    }
}
