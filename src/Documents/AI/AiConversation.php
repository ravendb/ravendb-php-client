<?php

namespace RavenDB\Documents\AI;

use Closure;
use RavenDB\Documents\Commands\Batches\CommandDataInterface;
use RavenDB\Documents\Commands\Batches\CopyAttachmentCommandData;
use RavenDB\Documents\Commands\Batches\PutAttachmentCommandData;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\AI\Agents\AiAgentActionRequest;
use RavenDB\Documents\Operations\AI\Agents\AiAgentActionRequestList;
use RavenDB\Documents\Operations\AI\Agents\AiAgentActionResponse;
use RavenDB\Documents\Operations\AI\Agents\AiAgentArtificialActionResponse;
use RavenDB\Documents\Operations\AI\Agents\ConversationResult;
use RavenDB\Documents\Operations\AI\Agents\RunConversationOperation;
use RavenDB\Documents\Operations\MaintenanceOperationExecutor;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use ReflectionClass;
use ReflectionFunction;
use Throwable;

class AiConversation implements AiConversationOperationsInterface
{
    private const THIS_DOCUMENT = "__this__";

    private MaintenanceOperationExecutor $executor;
    private DocumentConventions $conventions;
    private string $agentId;
    private string $conversationId;
    private ?AiConversationCreationOptions $options;
    private ?string $changeVector;

    private ?AiAgentActionRequestList $actionRequests = null;
    /** @var array<string, AiAgentActionResponse> */
    private array $actionResponses = [];
    /** @var AiAgentArtificialActionResponse[] */
    private array $artificialActions = [];
    /** @var ContentPart[] */
    private array $promptParts = [];
    /** @var CommandDataInterface[] */
    private array $attachmentsCommands = [];
    /** @var array<string, Closure> */
    private array $invocations = [];
    /** @var array<string, true> */
    private array $dispatchedToolIds = [];
    /** @var callable[] */
    private array $onUnhandledAction = [];

    public function __construct(
        MaintenanceOperationExecutor $executor,
        DocumentConventions $conventions,
        string $agentId,
        string $conversationId,
        ?AiConversationCreationOptions $options = null,
        ?string $changeVector = null
    ) {
        if ($agentId === '') {
            throw new IllegalArgumentException("agentId cannot be null or empty");
        }
        if ($conversationId === '') {
            throw new IllegalArgumentException("conversationId cannot be null or empty");
        }

        $this->executor = $executor;
        $this->conventions = $conventions;
        $this->agentId = $agentId;
        $this->conversationId = $conversationId;
        $this->options = $options;
        $this->changeVector = $changeVector;
    }

    public function getId(): string
    {
        if (str_ends_with($this->conversationId, "/") || str_ends_with($this->conversationId, "|")) {
            throw new IllegalStateException("This is a new conversation, the ID wasn't set yet, you have to call run() first");
        }

        return $this->conversationId;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function requiredActions(): AiAgentActionRequestList
    {
        return $this->actionRequests ?? throw new IllegalStateException("You have to call run() first");
    }

    public function addAttachment(string $name, mixed $stream, ?string $contentType): void
    {
        if ($stream === null) {
            throw new IllegalArgumentException("stream cannot be null");
        }

        $this->attachmentsCommands[] = new PutAttachmentCommandData(self::THIS_DOCUMENT, $name, $stream, $contentType, null);
    }

    public function copyAttachmentFrom(string $sourceDocumentId, string $fileName): void
    {
        if ($sourceDocumentId === '') {
            throw new IllegalArgumentException("sourceDocumentId cannot be null or empty");
        }
        if ($fileName === '') {
            throw new IllegalArgumentException("fileName cannot be null or empty");
        }

        $this->attachmentsCommands[] = new CopyAttachmentCommandData($sourceDocumentId, $fileName, self::THIS_DOCUMENT, $fileName, null);
    }

    public function addActionResponse(string $toolId, mixed $actionResponse): void
    {
        $content = $this->toResponseContent($toolId, $actionResponse);

        if (array_key_exists($toolId, $this->actionResponses)) {
            throw new IllegalStateException("An action response for tool-id '" . $toolId . "' was already added. Each tool call must have exactly one response. "
                . "If you're using handle(), return the value from the handler (don't call addActionResponse() manually).");
        }

        $this->actionResponses[$toolId] = new AiAgentActionResponse($toolId, $content);
    }

    public function addArtificialActionWithResponse(string $toolId, mixed $actionResponse): void
    {
        $this->artificialActions[] = new AiAgentArtificialActionResponse($toolId, $this->toResponseContent($toolId, $actionResponse));
    }

    private function toResponseContent(string $toolId, mixed $actionResponse): string
    {
        if ($toolId === '') {
            throw new IllegalArgumentException("toolId cannot be null or empty");
        }
        if ($actionResponse === null || $actionResponse === '') {
            throw new IllegalArgumentException("Action response for '" . $toolId . "' cannot be null or empty.");
        }

        return is_string($actionResponse) ? $actionResponse : $this->conventions->getEntityMapper()->serialize($actionResponse, 'json');
    }

    public function setUserPrompt(string $userPrompt): void
    {
        if ($userPrompt === '') {
            throw new IllegalArgumentException("userPrompt cannot be null or empty");
        }

        $this->promptParts = [];
        $this->addUserPrompt($userPrompt);
    }

    public function addUserPrompt(string ...$prompts): void
    {
        foreach ($prompts as $prompt) {
            if ($prompt === '') {
                throw new IllegalArgumentException("prompt cannot be null or empty");
            }

            $this->promptParts[] = new TextPart($prompt);
        }
    }

    public function handle(string $actionName, callable $action, ?AiHandleErrorStrategy $aiHandleError = null, ?string $argsClass = null): void
    {
        $action = Closure::fromCallable($action);
        $parameters = (new ReflectionFunction($action))->getNumberOfParameters();

        $this->receive($actionName, function (AiAgentActionRequest $request, mixed $args) use ($action, $parameters) {
            $result = $parameters >= 2 ? $action($request, $args) : $action($args);
            $this->addActionResponse($request->getToolId(), $result);
        }, $aiHandleError, $parameters == 0 ? 'string' : $argsClass);
    }

    public function receive(string $actionName, callable $action, ?AiHandleErrorStrategy $aiHandleError = null, ?string $argsClass = null): void
    {
        if (array_key_exists($actionName, $this->invocations)) {
            throw new IllegalStateException("Action '" . $actionName . "' already exists.");
        }

        $action = Closure::fromCallable($action);
        $withArgs = (new ReflectionFunction($action))->getNumberOfParameters() >= 2;
        $sendErrorsToModel = ($aiHandleError ?? AiHandleErrorStrategy::sendErrorsToModel())->isSendErrorsToModel();

        $this->invocations[$actionName] = function (AiAgentActionRequest $request) use ($action, $withArgs, $sendErrorsToModel, $argsClass) {
            $args = $withArgs ? $this->parseArguments($request->getArguments(), $argsClass) : null;

            try {
                $withArgs ? $action($request, $args) : $action($request);
            } catch (Throwable $e) {
                if (!$sendErrorsToModel) {
                    throw $e;
                }

                $this->addActionResponse($request->getToolId(), self::createErrorMessageForLlm($e));
            }
        };
    }

    private function parseArguments(?string $arguments, ?string $argsClass): mixed
    {
        if ($argsClass === 'string') {
            return $arguments;
        }

        $decoded = json_decode($arguments ?? 'null', true, 512, JSON_THROW_ON_ERROR);

        return $argsClass === null ? $decoded : $this->conventions->getEntityMapper()->denormalize($decoded, $argsClass);
    }

    public static function createErrorMessageForLlm(Throwable $e): string
    {
        $lines = [];
        for ($current = $e, $indent = 0; $current !== null; $current = $current->getPrevious(), $indent++) {
            $lines[] = str_repeat("  ", $indent) . (new ReflectionClass($current))->getShortName() . ": " . $current->getMessage();
        }

        return implode("\n", $lines);
    }

    public function addOnUnhandledActionListener(callable $listener): void
    {
        $this->onUnhandledAction[] = $listener;
    }

    public function removeOnUnhandledActionListener(callable $listener): void
    {
        $this->onUnhandledAction = array_values(array_filter($this->onUnhandledAction, fn($l) => $l !== $listener));
    }

    public function run(?string $answerClass = null): AiAnswer
    {
        if ($answerClass === null) {
            return $this->runWithSchema(AiOutputOptions::withNoSchema());
        }

        return $this->runLoop(null, null, null, $answerClass);
    }

    public function runWithSchema(string|object|array $outputOptionsSchemaOrSampleObject, ?string $answerClass = null): AiAnswer
    {
        $outputOptions = self::toOutputOptions($outputOptionsSchemaOrSampleObject);
        $answerClass = self::inferAnswerClass($outputOptions, $answerClass);
        self::validateOutputOptions($outputOptions, $answerClass);

        return $this->runLoop(null, null, $outputOptions, $answerClass);
    }

    public function stream(callable $streamedChunksCallback, ?string $streamPropertyPath = null, ?string $answerClass = null): AiAnswer
    {
        if ($answerClass === null) {
            return $this->streamWithSchema($streamPropertyPath ?? '', $streamedChunksCallback, AiOutputOptions::withNoSchema());
        }

        return $this->runLoop($streamPropertyPath ?? '', $streamedChunksCallback, null, $answerClass);
    }

    public function streamWithSchema(string $streamPropertyPath, callable $streamedChunksCallback, string|object|array $outputOptionsSchemaOrSampleObject, ?string $answerClass = null): AiAnswer
    {
        $outputOptions = self::toOutputOptions($outputOptionsSchemaOrSampleObject);
        $answerClass = self::inferAnswerClass($outputOptions, $answerClass);
        self::validateOutputOptions($outputOptions, $answerClass);

        return $this->runLoop($streamPropertyPath, $streamedChunksCallback, $outputOptions, $answerClass);
    }

    private static function toOutputOptions(string|object|array $value): AiOutputOptions
    {
        if ($value instanceof AiOutputOptions) {
            return $value;
        }

        return is_string($value) ? AiOutputOptions::withOutputSchema($value) : AiOutputOptions::withSampleObject($value);
    }

    private static function inferAnswerClass(AiOutputOptions $outputOptions, ?string $answerClass): ?string
    {
        if ($answerClass !== null || $outputOptions->isNoSchema()) {
            return $answerClass;
        }

        $sample = $outputOptions->getSampleObject();

        return is_object($sample) ? get_class($sample) : ConversationResult::ANSWER_AS_ARRAY;
    }

    private static function validateOutputOptions(AiOutputOptions $outputOptions, ?string $answerClass): void
    {
        if ($answerClass === null) {
            if ($outputOptions->getOutputSchema() !== null || $outputOptions->getSampleObject() !== null) {
                throw new IllegalStateException("When the answer type is a raw string you cannot set an output schema, because the model is expected to return just a string, with no structure. "
                    . "You can either set NoSchema to true, or remove the output schema and sample object.");
            }

            $outputOptions->setNoSchema(true);
            return;
        }

        if ($outputOptions->isNoSchema()) {
            throw new IllegalStateException("When NoSchema is set to true, the answer type cannot be a structured type like '" . $answerClass . "'. "
                . "You can either set NoSchema to false, or change the answer type to string.");
        }

        $sample = $outputOptions->getSampleObject();
        if (is_object($sample) && class_exists($answerClass) && !($sample instanceof $answerClass)) {
            throw new IllegalStateException("SampleObject is of type '" . get_class($sample) . "' but the expected answer type is '" . $answerClass . "'. "
                . "The sample object must match the answer type.");
        }
    }

    private function runLoop(?string $streamPropertyPath, ?callable $streamedChunksCallback, ?AiOutputOptions $outputOptions, ?string $answerClass): AiAnswer
    {
        $this->dispatchedToolIds = [];

        while (true) {
            $answer = $this->runInternal($streamPropertyPath, $streamedChunksCallback, $outputOptions, $answerClass);
            if ($this->handleServerReply($answer)) {
                return $answer;
            }
        }
    }

    private function handleServerReply(AiAnswer $answer): bool
    {
        if ($answer->getStatus()->isDone()) {
            return true;
        }

        if (count($this->actionRequests) == 0) {
            throw new IllegalStateException("There are no action requests to process, but Status was " . $answer->getStatus() . ", should not be possible.");
        }

        /** @var AiAgentActionRequest $action */
        foreach ($this->actionRequests as $action) {
            if (array_key_exists($action->getToolId(), $this->dispatchedToolIds)) {
                continue;
            }
            $this->dispatchedToolIds[$action->getToolId()] = true;

            if (array_key_exists($action->getName(), $this->invocations)) {
                ($this->invocations[$action->getName()])($action);
            } elseif (!empty($this->onUnhandledAction)) {
                foreach ($this->onUnhandledAction as $listener) {
                    $listener(new UnhandledActionEventArgs($this, $action));
                }
            } else {
                throw new IllegalStateException("There is no action defined for action '" . $action->getName() . "' on agent '" . $this->agentId . "' (" . $this->conversationId . "), "
                    . "but it was invoked by the model with: " . $action->getArguments() . ". "
                    . "Did you forget to call receive() or handle()? You can also handle unexpected action invocations using addOnUnhandledActionListener().");
            }
        }

        // nothing to tell the server: the pending action requests go back to the caller
        return count($this->actionResponses) == 0;
    }

    private function runInternal(?string $streamPropertyPath, ?callable $streamedChunksCallback, ?AiOutputOptions $outputOptions, ?string $answerClass): AiAnswer
    {
        if ($this->actionRequests !== null && count($this->actionRequests) == 0
            && empty($this->promptParts) && empty($this->actionResponses) && empty($this->attachmentsCommands)) {
            return new AiAnswer(AiConversationResult::done());
        }

        $operation = new RunConversationOperation(
            $this->agentId,
            $this->conversationId,
            $this->promptParts,
            array_values($this->actionResponses),
            $this->artificialActions,
            $this->options,
            $this->changeVector,
            $this->attachmentsCommands,
            $streamPropertyPath,
            $streamedChunksCallback,
            $outputOptions,
            $answerClass
        );

        try {
            /** @var ConversationResult $result */
            $result = $this->executor->send($operation);

            $this->changeVector = $result->getChangeVector();
            $this->conversationId = $result->getConversationId();
            $this->actionRequests = $result->getActionRequests() ?? new AiAgentActionRequestList();

            return new AiAnswer(
                count($this->actionRequests) > 0 ? AiConversationResult::actionRequired() : AiConversationResult::done(),
                $result->getResponse(),
                $result->getUsage(),
                $result->getElapsed()
            );
        } catch (ConcurrencyException $e) {
            $this->changeVector = $e->getActualChangeVector();
            throw $e;
        } finally {
            $this->promptParts = [];
            $this->actionResponses = [];
            $this->artificialActions = [];
            $this->attachmentsCommands = [];
        }
    }
}
