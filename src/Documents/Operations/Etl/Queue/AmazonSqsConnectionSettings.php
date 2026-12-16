<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AmazonSqsConnectionSettings
{
    #[SerializedName("Basic")]
    private ?AmazonSqsCredentials $basic = null;

    #[SerializedName("Passwordless")]
    private bool $passwordless = false;

    public function getBasic(): ?AmazonSqsCredentials
    {
        return $this->basic;
    }

    public function setBasic(?AmazonSqsCredentials $basic): void
    {
        $this->basic = $basic;
    }

    public function isPasswordless(): bool
    {
        return $this->passwordless;
    }

    public function setPasswordless(bool $passwordless): void
    {
        $this->passwordless = $passwordless;
    }
}
