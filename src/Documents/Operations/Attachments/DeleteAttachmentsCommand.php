<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class DeleteAttachmentsCommand extends VoidRavenCommand
{
    /** @var AttachmentRequest[] */
    private array $attachments;

    /**
     * @param AttachmentRequest[] $attachments
     */
    public function __construct(array $attachments)
    {
        parent::__construct();

        $this->attachments = $attachments;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/attachments/bulk";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'body' => json_encode([
                'Attachments' => array_map(fn(AttachmentRequest $a) => ['DocumentId' => $a->getDocumentId(), 'Name' => $a->getName()], $this->attachments),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE, $options);
    }
}
