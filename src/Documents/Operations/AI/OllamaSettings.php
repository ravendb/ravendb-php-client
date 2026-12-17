<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OllamaSettings extends OpenAiChatApiSettings
{
    #[SerializedName("Think")]
    private ?bool $think = null;

    public function __construct(?string $uri = null, ?string $model = null)
    {
        parent::__construct(null, $uri, $model);
    }

    #[SerializedName("Uri")]
    public function getUri(): ?string
    {
        return $this->getEndpoint();
    }

    public function setUri(?string $uri): void
    {
        $this->setEndpoint($uri);
    }

    public function validateFields(array &$errors): void
    {
        $this->coreValidateFields($errors);

        if (self::isNullOrWhiteSpace($this->getUri())) {
            $errors[] = "Value of `Uri` field cannot be empty.";
        }

        if ($this->getDimensions() !== null) {
            $errors[] = "`Dimensions` is not supported for Ollama.";
        }
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof OllamaSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = parent::compare($other);

        if (self::differs($this->think, $other->think)) {
            $differences |= AiSettingsCompareDifferences::ENDPOINT_CONFIGURATION;
        }

        return $differences;
    }

    public function getThink(): ?bool
    {
        return $this->think;
    }

    public function setThink(?bool $think): void
    {
        $this->think = $think;
    }
}
