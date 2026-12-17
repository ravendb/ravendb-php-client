<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Closure;
use RavenDB\Documents\AI\AiConversationCreationOptions;
use RavenDB\Documents\AI\AiOutputOptions;
use RavenDB\Documents\AI\ContentPart;
use RavenDB\Documents\Commands\Batches\CommandDataInterface;
use RavenDB\Documents\Commands\Batches\PutAttachmentCommandData;
use RavenDB\Documents\Commands\Batches\PutAttachmentCommandHelper;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\HttpCache;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponse;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ResponseDisposeHandling;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;

class RunConversationOperationCommand extends RavenCommand implements RaftCommandInterface
{
    private DocumentConventions $conventions;
    private string $agentId;
    private string $conversationId;
    /** @var ContentPart[] */
    private array $promptParts;
    /** @var AiAgentActionResponse[] */
    private array $actionResponses;
    /** @var AiAgentArtificialActionResponse[] */
    private array $artificialActions;
    private ?AiConversationCreationOptions $options;
    private ?string $changeVector;
    /** @var CommandDataInterface[] */
    private array $attachmentsCommands;
    private ?string $streamPropertyPath;
    private ?Closure $streamedChunksCallback;
    private ?AiOutputOptions $outputOptions;
    private ?string $answerClass;
    private ?bool $debug;
    private bool $cancelPendingActionTools;
    private string $raftId = '';

    public function __construct(
        DocumentConventions $conventions,
        string $agentId,
        string $conversationId,
        array $promptParts,
        array $actionResponses,
        array $artificialActions,
        ?AiConversationCreationOptions $options,
        ?string $changeVector,
        array $attachmentsCommands,
        ?string $streamPropertyPath,
        ?Closure $streamedChunksCallback,
        ?AiOutputOptions $outputOptions,
        ?string $answerClass,
        ?bool $debug,
        bool $cancelPendingActionTools
    ) {
        parent::__construct(ConversationResult::class);

        $this->conventions = $conventions;
        $this->agentId = $agentId;
        $this->conversationId = $conversationId;
        $this->promptParts = $promptParts;
        $this->actionResponses = $actionResponses;
        $this->artificialActions = $artificialActions;
        $this->options = $options;
        $this->changeVector = $changeVector;
        $this->attachmentsCommands = $attachmentsCommands;
        $this->streamPropertyPath = $streamPropertyPath;
        $this->streamedChunksCallback = $streamedChunksCallback;
        $this->outputOptions = $outputOptions;
        $this->answerClass = $answerClass;
        $this->debug = $debug;
        $this->cancelPendingActionTools = $cancelPendingActionTools;

        if ($streamPropertyPath !== null) {
            $this->responseType = RavenCommandResponseType::raw();
        }

        if (str_ends_with($conversationId, "|")) {
            $this->raftId = RaftIdGenerator::newId();
        }

        $streams = [];
        foreach ($attachmentsCommands as $command) {
            if ($command instanceof PutAttachmentCommandData) {
                if (in_array($command->getStream(), $streams, true)) {
                    PutAttachmentCommandHelper::throwStreamWasAlreadyUsed();
                }
                $streams[] = $command->getStream();
            }
        }
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/ai/agent"
            . "?conversationId=" . rawurlencode($this->conversationId)
            . "&agentId=" . rawurlencode($this->agentId);

        if ($this->changeVector !== null) {
            $url .= "&changeVector=" . rawurlencode($this->changeVector);
        }

        if ($this->streamPropertyPath !== null) {
            $url .= "&streaming=true&streamPropertyPath=" . rawurlencode($this->streamPropertyPath);
        }

        if ($this->debug !== null) {
            $url .= "&debug=" . ($this->debug ? "true" : "false");
        }

        $url .= "&cancelPendingActionTools=" . ($this->cancelPendingActionTools ? "true" : "false");

        return $url;
    }

    public function createBody(): array
    {
        $body = [
            "ActionResponses" => array_map(fn(AiAgentActionResponse $r) => ["ToolId" => $r->getToolId(), "Content" => $r->getContent()], $this->actionResponses),
            "ArtificialActions" => array_map(fn(AiAgentArtificialActionResponse $r) => ["ToolId" => $r->getToolId(), "Content" => $r->getContent()], $this->artificialActions),
            "CreationOptions" => ($this->options ?? new AiConversationCreationOptions())->toJson(),
            "UserPrompt" => array_map(fn(ContentPart $part) => $part->toJson(), $this->promptParts),
        ];

        if ($this->outputOptions !== null) {
            $body["OutputOptions"] = $this->outputOptions->toJson($this->conventions);
        }

        return $body;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        if (empty($this->attachmentsCommands)) {
            return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, [
                'json' => $this->createBody(),
                'headers' => ['Content-Type' => 'application/json'],
            ]);
        }

        // the server reads the parts by position: body, attachment commands, then one part per uploaded stream
        $fields = [
            'main' => json_encode($this->createBody()),
            'commands' => json_encode(["Commands" => array_map(fn(CommandDataInterface $c) => $c->serialize($this->conventions), $this->attachmentsCommands)]),
        ];

        $nameCounter = 1;
        foreach ($this->attachmentsCommands as $command) {
            if ($command instanceof PutAttachmentCommandData) {
                $stream = $command->getStream();
                $part = $stream instanceof DataPart ? $stream : new DataPart($stream, null, $command->getContentType());
                $part->getHeaders()->addTextHeader('Command-Type', 'AttachmentStream');
                $fields["attachment" . $nameCounter++] = $part;
            }
        }

        $formData = new FormDataPart($fields);

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, [
            'headers' => $formData->getPreparedHeaders()->toArray(),
            'body' => $formData->bodyToIterable(),
        ]);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = ConversationResult::fromJson(json_decode($response, true), $this->answerClass, $this->conventions);
    }

    public function processResponse(?HttpCache $cache, ?HttpResponse $response, string $url): ResponseDisposeHandling
    {
        if ($response === null || !$this->responseType->isRaw()) {
            return parent::processResponse($cache, $response, $url);
        }

        // shortcut: the streamed body is buffered and replayed line by line, switch to HttpClientInterface::stream() once it is on this branch
        $this->readStreamedLines(preg_split('/\r\n|\n/', $response->getContent()));

        return ResponseDisposeHandling::automatic();
    }

    /**
     * @param iterable<string> $lines
     */
    public function readStreamedLines(iterable $lines): void
    {
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            if (str_starts_with($line, "{")) {
                $final = json_decode($line, true);

                // an error raised after streaming started (HTTP 200) is written into the stream as the standard error payload
                if (!empty($final['Type'])) {
                    ExceptionDispatcher::throwException(new HttpResponse($line, $this->getStatusCode() ?: 200, []));
                }

                $this->setResponse($line, false);
                return;
            }

            ($this->streamedChunksCallback)(json_decode($line));
        }

        throw new IllegalStateException("No final result received in streaming response");
    }

    public function getRaftUniqueRequestId(): string
    {
        return $this->raftId;
    }
}
