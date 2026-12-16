<?php

namespace RavenDB\ServerWide\Tcp;

class AuthorizationInfo
{
    private ?AuthorizeMethod $authorizeAs = null;
    private ?string $authorizationFor = null;

    public function getAuthorizeAs(): ?AuthorizeMethod
    {
        return $this->authorizeAs;
    }

    public function setAuthorizeAs(?AuthorizeMethod $authorizeAs): void
    {
        $this->authorizeAs = $authorizeAs;
    }

    public function getAuthorizationFor(): ?string
    {
        return $this->authorizationFor;
    }

    public function setAuthorizationFor(?string $authorizationFor): void
    {
        $this->authorizationFor = $authorizationFor;
    }

    public function toJson(): array
    {
        return [
            'AuthorizeAs' => $this->authorizeAs?->getValue(),
            'AuthorizationFor' => $this->authorizationFor,
        ];
    }
}
