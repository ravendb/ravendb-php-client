<?php

namespace RavenDB\Documents\Operations\Attachments;

use DateTime;
use RavenDB\Constants\HttpStatusCode;
use RavenDB\Documents\Attachments\AttachmentType;
use RavenDB\Documents\Attachments\RemoteAttachmentFlags;
use RavenDB\Exceptions\Documents\Attachments\InvalidAttachmentRangeException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Extensions\HttpExtensions;
use RavenDB\Http\HttpCache;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponse;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ResponseDisposeHandling;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\StringUtils;
use RavenDB\Utils\UrlUtils;

class GetAttachmentCommand extends RavenCommand
{
    private ?string $documentId = null;
    private ?string $name = null;
    private ?AttachmentType $type = null;
    private ?string $changeVector = null;
    private ?int $from = null;
    private ?int $to = null;

    public function __construct(?string $documentId, ?string $name, ?AttachmentType $type, ?string $changeVector, ?int $from = null, ?int $to = null)
    {
        parent::__construct(CloseableAttachmentResult::class);

        if (StringUtils::isBlank($documentId)) {
            throw new IllegalArgumentException("DocumentId cannot be null or empty");
        }

        if (StringUtils::isBlank($name)) {
            throw new IllegalArgumentException("Name cannot be null or empty");
        }

        if (!$type->isDocument() && $changeVector == null) {
            throw new IllegalArgumentException("Change vector cannot be null for attachment type " . $type);
        }

        $this->documentId = $documentId;
        $this->name = $name;
        $this->type = $type;
        $this->changeVector = $changeVector;

        if (($from !== null && $from < 0) || ($to !== null && $to < 0) || ($from !== null && $to !== null && $from > $to)) {
            throw new IllegalArgumentException("Invalid attachment range '" . $from . "-" . $to . "'.");
        }

        $this->from = $from;
        $this->to = $to;

        $this->responseType = RavenCommandResponseType::empty();
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return
            $serverNode->getUrl() .
            "/databases/" .
            $serverNode->getDatabase() .
            "/attachments?id=" .
            UrlUtils::escapeDataString($this->documentId) .
            "&name=" .
            UrlUtils::escapeDataString($this->name);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $request = new HttpRequest($this->createUrl($serverNode));

        if ($this->from !== null || $this->to !== null) {
            $request->addHeader('Range', 'bytes=' . $this->from . '-' . $this->to);
        }

        if ($this->type->isRevision()) {
            $request->setMethod(HttpRequest::POST);
            $options = [
                'json' => [
                    "Type" => "Revision",
                    "ChangeVector" => $this->changeVector
                ],
                'headers' => [
                    'Content-Type' => 'application/json'
                ]
            ];

            $request->setOptions($options);
        }

        return $request;
    }

    public function processResponse(?HttpCache $cache, ?HttpResponse $response, string $url): ResponseDisposeHandling
    {
        $contentType = $response->getFirstHeader('Content-Type');
        $changeVector = HttpExtensions::getEtagHeader($response);
        $hash = $response->getFirstHeader("Attachment-Hash");
        $size = 0;

        $sizeHeader = $response->getFirstHeader("Attachment-Size");
        if ($sizeHeader != null) {
            $size = intval($sizeHeader);
        }

        $attachmentDetails = new AttachmentDetails();
        $attachmentDetails->setContentType($contentType);
        $attachmentDetails->setName($this->name);
        $attachmentDetails->setHash($hash);
        $attachmentDetails->setSize($size);
        $attachmentDetails->setChangeVector($changeVector);
        $attachmentDetails->setDocumentId($this->documentId);
        $attachmentDetails->setRemoteParameters($this->readRemoteParameters($response));

        $this->result = new CloseableAttachmentResult($response, $attachmentDetails);

        return ResponseDisposeHandling::manually();
    }

    private function readRemoteParameters(HttpResponse $response): ?RemoteAttachmentParameters
    {
        $identifierHeader = $response->getFirstHeader('Attachment-RemoteParameters-Identifier');
        $identifier = $identifierHeader !== null ? rawurldecode($identifierHeader) : null;
        if (empty($identifier)) {
            return null;
        }

        $at = $this->getRequiredHeader($response, 'Attachment-RemoteParameters-At');
        try {
            $remoteAt = new DateTime($at);
        } catch (\Exception) {
            $this->throwOnBadHeader('Attachment-RemoteParameters-At', $at);
        }

        $flags = $this->getRequiredHeader($response, 'Attachment-RemoteParameters-Flags');
        if (!in_array($flags, ['None', 'Remote'])) {
            $this->throwOnBadHeader('Attachment-RemoteParameters-Flags', $flags);
        }

        $remoteParameters = new RemoteAttachmentParameters($identifier, $remoteAt);
        $remoteParameters->setFlags(new RemoteAttachmentFlags($flags));

        return $remoteParameters;
    }

    private function getRequiredHeader(HttpResponse $response, string $header): string
    {
        $value = $response->getFirstHeader($header);
        if ($value === null) {
            throw new IllegalStateException("Attachment remote parameters header '" . $header . "' is missing for attachment '" . $this->name . "' on document '" . $this->documentId . "'.");
        }

        return $value;
    }

    private function throwOnBadHeader(string $header, string $value): never
    {
        throw new IllegalStateException("Attachment remote parameters header '" . $header . "' has invalid value '" . $value . "' for attachment '" . $this->name . "' on document '" . $this->documentId . "'.");
    }

    public function onResponseFailure(HttpResponse $response): void
    {
        if ($response->getStatusCode() == HttpStatusCode::RANGE_NOT_SATISFIABLE) {
            throw new InvalidAttachmentRangeException("There requested range '" . $this->from . "-" . $this->to . "' is invalid for '" . $this->name . "' in document '" . $this->documentId . "'.");
        }
    }
}
