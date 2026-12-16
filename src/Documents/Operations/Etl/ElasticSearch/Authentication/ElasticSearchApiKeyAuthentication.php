<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ElasticSearchApiKeyAuthentication
{
    #[SerializedName("ApiKeyId")]
    private ?string $apiKeyId = null;
    #[SerializedName("ApiKey")]
    private ?string $apiKey = null;

    public function getApiKeyId(): ?string
    {
        return $this->apiKeyId;
    }

    public function setApiKeyId(?string $apiKeyId): void
    {
        $this->apiKeyId = $apiKeyId;
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function setApiKey(?string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }
}
