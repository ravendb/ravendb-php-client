<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\AI\AiUsage;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Type\Duration;

class ConversationResult
{
    public const ANSWER_AS_ARRAY = 'array';

    private ?string $conversationId = null;
    private ?string $changeVector = null;
    private mixed $response = null;
    private ?AiUsage $totalUsage = null;
    private ?AiUsage $usage = null;
    private ?Duration $elapsed = null;
    private ?AiAgentActionRequestList $actionRequests = null;

    /**
     * @param string|null $answerClass null keeps the response as the server sent it, ANSWER_AS_ARRAY decodes it, a class name maps it to that class
     */
    public static function fromJson(array $json, ?string $answerClass, DocumentConventions $conventions): ConversationResult
    {
        $mapper = JsonExtensions::getDefaultMapper();

        $result = new ConversationResult();
        $result->conversationId = $json['ConversationId'] ?? null;
        $result->changeVector = $json['ChangeVector'] ?? null;
        $result->totalUsage = isset($json['TotalUsage']) ? $mapper->denormalize($json['TotalUsage'], AiUsage::class) : null;
        $result->usage = isset($json['Usage']) ? $mapper->denormalize($json['Usage'], AiUsage::class) : null;

        $elapsed = $json['Elapsed'] ?? null;
        $result->elapsed = is_string($elapsed) && substr_count($elapsed, ':') == 2 ? Duration::fromString($elapsed) : null;

        if (isset($json['ActionRequests'])) {
            $result->actionRequests = new AiAgentActionRequestList();
            foreach ($json['ActionRequests'] as $actionRequest) {
                $result->actionRequests->append($mapper->denormalize($actionRequest, AiAgentActionRequest::class));
            }
        }

        $response = $json['Response'] ?? null;
        if ($answerClass !== null && $answerClass !== self::ANSWER_AS_ARRAY && is_array($response)) {
            $response = $conventions->getEntityMapper()->denormalize($response, $answerClass);
        }
        $result->response = $response;

        return $result;
    }

    public function getConversationId(): ?string
    {
        return $this->conversationId;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function getResponse(): mixed
    {
        return $this->response;
    }

    public function getTotalUsage(): ?AiUsage
    {
        return $this->totalUsage;
    }

    public function getUsage(): ?AiUsage
    {
        return $this->usage;
    }

    public function getElapsed(): ?Duration
    {
        return $this->elapsed;
    }

    public function getActionRequests(): ?AiAgentActionRequestList
    {
        return $this->actionRequests;
    }
}
