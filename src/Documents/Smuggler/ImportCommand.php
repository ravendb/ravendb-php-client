<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ServerNode;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;

class ImportCommand extends RavenCommand
{
    private const IMPORT_OPTIONS = 'importOptions';

    private DatabaseSmugglerImportOptions $options;
    /** @var resource */
    private $stream;
    private int $operationId;

    /**
     * @param resource $stream
     */
    public function __construct(DatabaseSmugglerImportOptions $options, $stream, int $operationId, ?string $nodeTag)
    {
        parent::__construct();

        $this->options = $options;
        $this->stream = $stream;
        $this->operationId = $operationId;
        $this->selectedNodeTag = $nodeTag;
        $this->responseType = RavenCommandResponseType::empty();
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/smuggler/import?operationId=' . $this->operationId;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        rewind($this->stream);

        $form = new FormDataPart([
            self::IMPORT_OPTIONS => json_encode($this->options->toRequestBody(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'file' => new DataPart($this->stream, 'name', 'application/octet-stream', 'binary'),
        ]);

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, [
            'headers' => $form->getPreparedHeaders()->toArray(),
            'body' => $form->bodyToIterable(),
        ]);
    }
}
