<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GoogleSettings extends OpenAiBaseSettings
{
    #[SerializedName("AiVersion")]
    private ?GoogleAiVersion $aiVersion = null;

    public function __construct(
        ?string $model = null,
        ?string $apiKey = null,
        ?string $endpoint = null,
        ?GoogleAiVersion $aiVersion = null,
        ?int $dimensions = null,
        ?float $temperature = null
    ) {
        parent::__construct($apiKey, $endpoint, $model, $dimensions, $temperature);
        $this->aiVersion = $aiVersion;
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof GoogleSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = parent::compare($other);

        if (self::differs($this->aiVersion, $other->aiVersion)) {
            $differences |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        return $differences;
    }

    public function getAiVersion(): ?GoogleAiVersion
    {
        return $this->aiVersion;
    }

    public function setAiVersion(?GoogleAiVersion $aiVersion): void
    {
        $this->aiVersion = $aiVersion;
    }
}
