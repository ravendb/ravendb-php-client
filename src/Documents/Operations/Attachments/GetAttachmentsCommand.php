<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Documents\Attachments\AttachmentType;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\HttpCache;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponse;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ResponseDisposeHandling;
use RavenDB\Http\ServerNode;

class GetAttachmentsCommand extends RavenCommand
{
    /** @var AttachmentRequest[] */
    private array $attachments;
    private AttachmentType $type;

    /**
     * @param AttachmentRequest[] $attachments
     */
    public function __construct(array $attachments, AttachmentType $type)
    {
        parent::__construct(AttachmentIteratorResultArray::class);

        $this->attachments = $attachments;
        $this->type = $type;
        $this->responseType = RavenCommandResponseType::empty();
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/attachments/bulk";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'body' => json_encode([
                'AttachmentType' => $this->type->getValue(),
                'Attachments' => array_map(fn(AttachmentRequest $a) => ['DocumentId' => $a->getDocumentId(), 'Name' => $a->getName()], $this->attachments),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function processResponse(?HttpCache $cache, ?HttpResponse $response, string $url): ResponseDisposeHandling
    {
        $content = $response->getContent();
        $metadataLength = self::findEndOfFirstJsonObject($content);
        $metadata = json_decode(substr($content, 0, $metadataLength), true);

        $mapper = JsonExtensions::getDefaultMapper();
        $results = new AttachmentIteratorResultArray();
        $position = $metadataLength;
        foreach ($metadata['AttachmentsMetadata'] ?? [] as $attachmentMetadata) {
            $details = $mapper->denormalize($attachmentMetadata, AttachmentDetails::class);
            $results->append(new AttachmentIteratorResult($details, substr($content, $position, $details->getSize())));
            $position += $details->getSize();
        }

        $this->result = $results;

        return ResponseDisposeHandling::automatic();
    }

    private static function findEndOfFirstJsonObject(string $content): int
    {
        $depth = 0;
        $inString = false;
        $length = strlen($content);

        for ($i = 0; $i < $length; $i++) {
            $char = $content[$i];

            if ($inString) {
                if ($char == '\\') {
                    $i++;
                } elseif ($char == '"') {
                    $inString = false;
                }
                continue;
            }

            if ($char == '"') {
                $inString = true;
            } elseif ($char == '{') {
                $depth++;
            } elseif ($char == '}') {
                $depth--;
                if ($depth == 0) {
                    return $i + 1;
                }
            }
        }

        throw new IllegalStateException("Unable to parse attachments metadata from the response.");
    }
}
