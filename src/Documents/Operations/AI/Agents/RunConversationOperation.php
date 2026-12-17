<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Closure;
use RavenDB\Documents\AI\AiConversationCreationOptions;
use RavenDB\Documents\AI\AiOutputOptions;
use RavenDB\Documents\AI\ContentPart;
use RavenDB\Documents\AI\TextPart;
use RavenDB\Documents\Commands\Batches\CommandDataInterface;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RavenCommand;

class RunConversationOperation implements MaintenanceOperationInterface
{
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

    /**
     * @param ContentPart[]|string $promptParts
     * @param AiAgentActionResponse[] $actionResponses
     * @param AiAgentArtificialActionResponse[] $artificialActions
     * @param CommandDataInterface[] $attachmentsCommands PutAttachmentCommandData or CopyAttachmentCommandData targeting "__this__"
     * @param string|null $answerClass see ConversationResult::fromJson
     */
    public function __construct(
        ?string $agentId,
        ?string $conversationId,
        array|string $promptParts = [],
        array $actionResponses = [],
        array $artificialActions = [],
        ?AiConversationCreationOptions $options = null,
        ?string $changeVector = null,
        array $attachmentsCommands = [],
        ?string $streamPropertyPath = null,
        ?callable $streamedChunksCallback = null,
        ?AiOutputOptions $outputOptions = null,
        ?string $answerClass = null,
        ?bool $debug = null,
        bool $cancelPendingActionTools = false
    ) {
        if ($agentId === null || $agentId === '') {
            throw new IllegalArgumentException("agentId cannot be null or empty");
        }
        if ($conversationId === null || $conversationId === '') {
            throw new IllegalArgumentException("conversationId cannot be null or empty");
        }
        if (($streamPropertyPath === null) !== ($streamedChunksCallback === null)) {
            throw new IllegalStateException("Both streamPropertyPath and streamedChunksCallback must be specified together");
        }

        $this->agentId = $agentId;
        $this->conversationId = $conversationId;
        $this->promptParts = is_string($promptParts) ? [new TextPart($promptParts)] : $promptParts;
        $this->actionResponses = $actionResponses;
        $this->artificialActions = $artificialActions;
        $this->options = $options;
        $this->changeVector = $changeVector;
        $this->attachmentsCommands = $attachmentsCommands;
        $this->streamPropertyPath = $streamPropertyPath;
        $this->streamedChunksCallback = $streamedChunksCallback === null ? null : Closure::fromCallable($streamedChunksCallback);
        $this->outputOptions = $outputOptions;
        $this->answerClass = $answerClass;
        $this->debug = $debug;
        $this->cancelPendingActionTools = $cancelPendingActionTools;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new RunConversationOperationCommand(
            $conventions,
            $this->agentId,
            $this->conversationId,
            $this->promptParts,
            $this->actionResponses,
            $this->artificialActions,
            $this->options,
            $this->changeVector,
            $this->attachmentsCommands,
            $this->streamPropertyPath,
            $this->streamedChunksCallback,
            $this->outputOptions,
            $this->answerClass,
            $this->debug,
            $this->cancelPendingActionTools
        );
    }
}
