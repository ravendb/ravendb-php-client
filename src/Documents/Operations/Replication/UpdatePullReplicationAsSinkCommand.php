<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Operations\ModifyOngoingTaskResult;
use RavenDB\Utils\RaftIdGenerator;

class UpdatePullReplicationAsSinkCommand extends RavenCommand implements RaftCommandInterface
{
    private PullReplicationAsSink $pullReplication;
    private bool $useServerCertificate;

    public function __construct(PullReplicationAsSink $pullReplication, bool $useServerCertificate = false)
    {
        parent::__construct(ModifyOngoingTaskResult::class);

        $this->pullReplication = $pullReplication;
        $this->useServerCertificate = $useServerCertificate;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/tasks/sink-pull-replication";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => ['PullReplicationAsSink' => $this->createReplicationJson()],
            'headers' => ['Content-Type' => 'application/json'],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function createReplicationJson(): array
    {
        $name = $this->pullReplication->getName() ?? $this->pullReplication->getHubName();
        $this->pullReplication->setAllowedHubToSinkPaths(
            PullReplicationPathFilterUtils::normalizeAndValidate($this->pullReplication->getAllowedHubToSinkPaths(), $name)
        );
        $this->pullReplication->setAllowedSinkToHubPaths(
            PullReplicationPathFilterUtils::normalizeAndValidate($this->pullReplication->getAllowedSinkToHubPaths(), $name)
        );

        $json = $this->pullReplication->toJson();

        if ($this->pullReplication->getCertificateWithPrivateKey() === null && $this->useServerCertificate) {
            unset($json['CertificateWithPrivateKey']);
        }

        return $json;
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            self::throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, ModifyOngoingTaskResult::class, 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
