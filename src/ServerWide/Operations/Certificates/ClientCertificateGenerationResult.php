<?php

namespace RavenDB\ServerWide\Operations\Certificates;

class ClientCertificateGenerationResult
{
    public function getMessage(): string
    {
        return "Client certificate was generated.";
    }

    public function shouldPersist(): bool
    {
        return false;
    }
}
