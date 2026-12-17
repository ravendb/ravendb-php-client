<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OpenAiSettings extends OpenAiChatApiSettings
{
    #[SerializedName("OrganizationId")]
    private ?string $organizationId = null;

    #[SerializedName("ProjectId")]
    private ?string $projectId = null;

    #[SerializedName("Seed")]
    private ?int $seed = null;

    public function __construct(
        ?string $apiKey = null,
        ?string $endpoint = null,
        ?string $model = null,
        ?string $organizationId = null,
        ?string $projectId = null,
        ?int $dimensions = null,
        ?float $temperature = null,
        ?string $reasoningEffort = null,
        ?int $seed = null
    ) {
        parent::__construct($apiKey, $endpoint, $model, $dimensions, $temperature);
        $this->organizationId = $organizationId;
        $this->projectId = $projectId;
        $this->setReasoningEffort($reasoningEffort);
        $this->seed = $seed;
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof OpenAiSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = parent::compare($other);

        if (self::differs($this->organizationId, $other->organizationId) || self::differs($this->projectId, $other->projectId)) {
            $differences |= AiSettingsCompareDifferences::AUTHENTICATION_SETTINGS;
        }

        return $differences;
    }

    public function getOrganizationId(): ?string
    {
        return $this->organizationId;
    }

    public function setOrganizationId(?string $organizationId): void
    {
        $this->organizationId = $organizationId;
    }

    public function getProjectId(): ?string
    {
        return $this->projectId;
    }

    public function setProjectId(?string $projectId): void
    {
        $this->projectId = $projectId;
    }

    /** @deprecated Sent on the Chat Completions API only: the Responses API has no seed field, and OpenAI marks seed as deprecated. */
    public function getSeed(): ?int
    {
        return $this->seed;
    }

    /** @deprecated Sent on the Chat Completions API only: the Responses API has no seed field, and OpenAI marks seed as deprecated. */
    public function setSeed(?int $seed): void
    {
        $this->seed = $seed;
    }
}
