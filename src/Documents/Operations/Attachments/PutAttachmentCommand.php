<?php

namespace RavenDB\Documents\Operations\Attachments;

use DateTimeImmutable;
use DateTimeZone;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Primitives\NetISO8601Utils;
use RavenDB\Utils\StringUtils;
use RavenDB\Utils\UrlUtils;

class PutAttachmentCommand extends RavenCommand
{
    private ?string $documentId = null;
    private ?string $name = null;
    private $stream = null;
    private ?string $contentType = null;
    private ?string $changeVector = null;
    private ?RemoteAttachmentParameters $remoteParameters = null;

    /**
     * @param string|null $documentId
     * @param string|null $name
     * @param mixed $stream
     * @param string|null $contentType
     * @param string|null $changeVector
     * @param RemoteAttachmentParameters|null $remoteParameters
     */
    public function __construct(?string $documentId, ?string $name, $stream, ?string $contentType = null, ?string $changeVector = null, ?RemoteAttachmentParameters $remoteParameters = null)
    {
        parent::__construct(AttachmentDetails::class);

        if (StringUtils::isBlank($documentId)) {
            throw new IllegalArgumentException("documentId cannot be null");
        }

        if (StringUtils::isBlank($name)) {
            throw new IllegalArgumentException("name cannot be null");
        }

        $this->documentId = $documentId;
        $this->name = $name;
        $this->stream = $stream;
        $this->contentType = $contentType;
        $this->changeVector = $changeVector;
        $this->remoteParameters = $remoteParameters;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url =
            $serverNode->getUrl() .
            "/databases/" .
            $serverNode->getDatabase() .
            "/attachments?id=" .
            UrlUtils::escapeDataString($this->documentId) .
            "&name=" .
            UrlUtils::escapeDataString($this->name);

        if (StringUtils::isNotEmpty($this->contentType)) {
            $url .= "&contentType=" . UrlUtils::escapeDataString($this->contentType);
        }

        if ($this->remoteParameters != null) {
            $remoteAt = DateTimeImmutable::createFromInterface($this->remoteParameters->getAt())->setTimezone(new DateTimeZone('UTC'));
            $url .= "&remoteAt=" . UrlUtils::escapeDataString(NetISO8601Utils::format($remoteAt));
            $url .= "&remoteIdentifier=" . UrlUtils::escapeDataString($this->remoteParameters->getIdentifier());
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'body' => $this->stream
        ];

        $request = new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT, $options);

        $this->addChangeVectorIfNotNull($this->changeVector, $request);

        return $request;
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
