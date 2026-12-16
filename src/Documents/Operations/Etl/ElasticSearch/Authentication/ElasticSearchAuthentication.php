<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ElasticSearchAuthentication
{
    #[SerializedName("ApiKey")]
    private ?ElasticSearchApiKeyAuthentication $apiKey = null;
    #[SerializedName("Basic")]
    private ?ElasticSearchBasicAuthentication $basic = null;
    #[SerializedName("Certificate")]
    private ?ElasticSearchCertificateAuthentication $certificate = null;

    public function getApiKey(): ?ElasticSearchApiKeyAuthentication
    {
        return $this->apiKey;
    }

    public function setApiKey(?ElasticSearchApiKeyAuthentication $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    public function getBasic(): ?ElasticSearchBasicAuthentication
    {
        return $this->basic;
    }

    public function setBasic(?ElasticSearchBasicAuthentication $basic): void
    {
        $this->basic = $basic;
    }

    public function getCertificate(): ?ElasticSearchCertificateAuthentication
    {
        return $this->certificate;
    }

    public function setCertificate(?ElasticSearchCertificateAuthentication $certificate): void
    {
        $this->certificate = $certificate;
    }
}
