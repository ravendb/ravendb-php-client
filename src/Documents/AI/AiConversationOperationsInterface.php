<?php

namespace RavenDB\Documents\AI;

use RavenDB\Documents\Operations\AI\Agents\AiAgentActionRequestList;

interface AiConversationOperationsInterface
{
    /**
     * Registers a handler whose return value is sent to the model as the action response.
     * The handler gets ($args) or ($request, $args); $args is mapped to $argsClass, or decoded to an array when it is null.
     */
    public function handle(string $actionName, callable $action, ?AiHandleErrorStrategy $aiHandleError = null, ?string $argsClass = null): void;

    /**
     * Registers a handler that responds on its own via addActionResponse(); gets ($request) or ($request, $args).
     */
    public function receive(string $actionName, callable $action, ?AiHandleErrorStrategy $aiHandleError = null, ?string $argsClass = null): void;

    /**
     * @param string|null $answerClass null asks the model for plain text, "array" or a class name use the agent's output schema
     */
    public function run(?string $answerClass = null): AiAnswer;

    public function runWithSchema(string|object|array $outputOptionsSchemaOrSampleObject, ?string $answerClass = null): AiAnswer;

    /**
     * @param callable(string): void $streamedChunksCallback
     * @param string|null $streamPropertyPath null streams plain text, otherwise the property of the agent's output schema to stream
     */
    public function stream(callable $streamedChunksCallback, ?string $streamPropertyPath = null, ?string $answerClass = null): AiAnswer;

    /**
     * @param callable(string): void $streamedChunksCallback
     */
    public function streamWithSchema(string $streamPropertyPath, callable $streamedChunksCallback, string|object|array $outputOptionsSchemaOrSampleObject, ?string $answerClass = null): AiAnswer;

    public function getId(): string;

    public function getChangeVector(): ?string;

    public function requiredActions(): AiAgentActionRequestList;

    public function addActionResponse(string $toolId, mixed $actionResponse): void;

    public function addArtificialActionWithResponse(string $toolId, mixed $actionResponse): void;

    public function setUserPrompt(string $userPrompt): void;

    public function addUserPrompt(string ...$prompts): void;

    /**
     * @param string|resource $stream
     */
    public function addAttachment(string $name, mixed $stream, ?string $contentType): void;

    public function copyAttachmentFrom(string $sourceDocumentId, string $fileName): void;

    /**
     * @param callable(UnhandledActionEventArgs): void $listener
     */
    public function addOnUnhandledActionListener(callable $listener): void;

    public function removeOnUnhandledActionListener(callable $listener): void;
}
