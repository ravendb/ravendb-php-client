<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;

class ReplayTransactionsRecordingCommand extends RavenCommand
{
    /** @var resource */
    private $replayStream;
    private int $operationId;

    /**
     * @param resource $replayStream
     */
    public function __construct($replayStream, int $operationId)
    {
        parent::__construct(ReplayTxOperationResult::class);

        $this->replayStream = $replayStream;
        $this->operationId = $operationId;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/transactions/replay?operationId=" . $this->operationId;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        rewind($this->replayStream);
        $formData = new FormDataPart(['file' => new DataPart($this->replayStream, 'name')]);

        $options = [
            'headers' => $formData->getPreparedHeaders()->toArray(),
            'body' => $formData->bodyToIterable(),
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            self::throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->getResultClass(), 'json');
    }
}
