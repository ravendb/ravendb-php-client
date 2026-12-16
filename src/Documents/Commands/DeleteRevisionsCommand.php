<?php

namespace RavenDB\Documents\Commands;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use RavenDB\Documents\Operations\Revisions\DeleteRevisionsOperationParameters;
use RavenDB\Documents\Operations\Revisions\DeleteRevisionsOperationResult;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Primitives\NetISO8601Utils;

class DeleteRevisionsCommand extends RavenCommand
{
    private DeleteRevisionsOperationParameters $parameters;

    public function __construct(DeleteRevisionsOperationParameters $parameters)
    {
        parent::__construct(DeleteRevisionsOperationResult::class);
        $this->parameters = $parameters;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/revisions";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => [
                'DocumentIds' => $this->parameters->getDocumentIds(),
                'RemoveForceCreatedRevisions' => $this->parameters->isRemoveForceCreatedRevisions(),
                'RevisionsChangeVectors' => $this->parameters->getRevisionsChangeVectors(),
                'From' => self::formatUtc($this->parameters->getFrom()),
                'To' => self::formatUtc($this->parameters->getTo()),
            ],
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, DeleteRevisionsOperationResult::class, 'json');
    }

    private static function formatUtc(?DateTimeInterface $date): ?string
    {
        if ($date === null) {
            return null;
        }

        return NetISO8601Utils::format(DateTimeImmutable::createFromInterface($date)->setTimezone(new DateTimeZone('UTC')), true);
    }
}
