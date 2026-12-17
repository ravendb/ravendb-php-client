<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AzureOpenAiSettings extends OpenAiChatApiSettings
{
    #[SerializedName("DeploymentName")]
    private ?string $deploymentName = null;

    public function __construct(
        ?string $apiKey = null,
        ?string $endpoint = null,
        ?string $model = null,
        ?string $deploymentName = null,
        ?int $dimensions = null,
        ?float $temperature = null
    ) {
        parent::__construct($apiKey, $endpoint, $model, $dimensions, $temperature);
        $this->deploymentName = $deploymentName;
    }

    public function validateFields(array &$errors): void
    {
        parent::validateFields($errors);

        if (self::isNullOrWhiteSpace($this->deploymentName)) {
            $errors[] = "Value for `DeploymentName` field cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->getEndpoint())) {
            $errors[] = "Value of `Endpoint` field cannot be empty.";
        }
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof AzureOpenAiSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = parent::compare($other);

        if (self::differs($this->deploymentName, $other->deploymentName)) {
            $differences |= AiSettingsCompareDifferences::DEPLOYMENT_CONFIGURATION;
        }

        return $differences;
    }

    public function getDeploymentName(): ?string
    {
        return $this->deploymentName;
    }

    public function setDeploymentName(?string $deploymentName): void
    {
        $this->deploymentName = $deploymentName;
    }
}
