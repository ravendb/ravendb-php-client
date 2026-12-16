<?php

namespace RavenDB\Documents\Session;

use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponseInterface;
use RavenDB\Primitives\EventArgs;
use Throwable;

class FailedRequestEventArgs extends EventArgs
{
    private ?string $database;
    private ?string $url;
    private ?Throwable $exception;
    private ?HttpResponseInterface $response;
    private ?HttpRequestInterface $request;

    public function __construct(
        ?string $database,
        ?string $url,
        ?Throwable $exception,
        ?HttpResponseInterface $response = null,
        ?HttpRequestInterface $request = null
    ) {
        $this->database = $database;
        $this->url = $url;
        $this->exception = $exception;
        $this->response = $response;
        $this->request = $request;
    }

    public function getDatabase(): ?string
    {
        return $this->database;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function getException(): ?Throwable
    {
        return $this->exception;
    }

    public function getResponse(): ?HttpResponseInterface
    {
        return $this->response;
    }

    public function getRequest(): ?HttpRequestInterface
    {
        return $this->request;
    }
}
