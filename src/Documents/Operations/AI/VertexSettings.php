<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class VertexSettings extends AbstractAiSettings
{
    private const PROJECT_ID_PROPERTY_NAME = "project_id";

    #[SerializedName("Model")]
    private ?string $model = null;

    #[SerializedName("GoogleCredentialsJson")]
    private ?string $googleCredentialsJson = null;

    #[SerializedName("AiVersion")]
    private ?VertexAiVersion $aiVersion = null;

    #[SerializedName("Location")]
    private ?string $location = null;

    public function __construct(?string $model = null, ?string $googleCredentialsJson = null, ?string $location = null, ?VertexAiVersion $aiVersion = null)
    {
        $this->model = $model;
        $this->googleCredentialsJson = $googleCredentialsJson;
        $this->location = $location;
        $this->aiVersion = $aiVersion;
    }

    public function validateFields(array &$errors): void
    {
        parent::validateFields($errors);

        if (self::isNullOrWhiteSpace($this->model)) {
            $errors[] = "Value of `Model` field cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->googleCredentialsJson)) {
            $errors[] = "Value of `GoogleCredentialsJson` field cannot be empty.";
        } elseif (self::isNullOrWhiteSpace($this->findProjectId())) {
            $errors[] = "Value of `" . self::PROJECT_ID_PROPERTY_NAME . "` field in `GoogleCredentialsJson` cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->location)) {
            $errors[] = "Value of `Location` field cannot be empty.";
        }
    }

    private function findProjectId(): ?string
    {
        $credentials = json_decode($this->googleCredentialsJson, true);
        if (!is_array($credentials)) {
            return null;
        }

        foreach ($credentials as $key => $value) {
            if (strcasecmp($key, self::PROJECT_ID_PROPERTY_NAME) == 0) {
                return is_string($value) ? $value : null;
            }
        }

        return null;
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof VertexSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = AiSettingsCompareDifferences::NONE;

        if (self::differs($this->model, $other->model) || self::differs($this->aiVersion, $other->aiVersion)) {
            $differences |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        if (self::differs($this->googleCredentialsJson, $other->googleCredentialsJson)) {
            $differences |= AiSettingsCompareDifferences::AUTHENTICATION_SETTINGS;
        }

        if (self::differs($this->location, $other->location)) {
            $differences |= AiSettingsCompareDifferences::DEPLOYMENT_CONFIGURATION;
        }

        return $differences;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): void
    {
        $this->model = $model;
    }

    public function getGoogleCredentialsJson(): ?string
    {
        return $this->googleCredentialsJson;
    }

    public function setGoogleCredentialsJson(?string $googleCredentialsJson): void
    {
        $this->googleCredentialsJson = $googleCredentialsJson;
    }

    public function getAiVersion(): ?VertexAiVersion
    {
        return $this->aiVersion;
    }

    public function setAiVersion(?VertexAiVersion $aiVersion): void
    {
        $this->aiVersion = $aiVersion;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(?string $location): void
    {
        $this->location = $location;
    }
}
