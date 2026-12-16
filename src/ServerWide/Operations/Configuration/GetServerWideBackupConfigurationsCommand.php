<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetServerWideBackupConfigurationsCommand extends RavenCommand
{
    public function __construct()
    {
        parent::__construct(ServerWideBackupConfigurationArray::class);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/admin/configuration/server-wide/tasks?type=' . OngoingTaskType::BACKUP;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = new ServerWideBackupConfigurationArray();
        foreach (json_decode($response, true)['Results'] ?? [] as $item) {
            $this->result->append($this->getMapper()->denormalize($item, ServerWideBackupConfiguration::class));
        }
    }
}
