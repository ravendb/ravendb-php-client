<?php

namespace RavenDB\Http;

use Symfony\Contracts\HttpClient\ResponseInterface;

class StreamedHttpResponse extends HttpResponse
{
    private ResponseInterface $response;

    /** @var resource|null */
    private $body = null;

    public function __construct(ResponseInterface $response)
    {
        $this->response = $response;
        parent::__construct('', $response->getStatusCode(), $response->getHeaders(false));
    }

    public function getContent(): string
    {
        return $this->response->getContent(false);
    }

    /**
     * @return resource
     */
    public function getBody()
    {
        if ($this->body === null) {
            $this->body = $this->response->toStream(false);
        }
        return $this->body;
    }

    public function close(): void
    {
        $this->response->cancel();
        if (is_resource($this->body)) {
            fclose($this->body);
        }
        $this->body = null;
    }
}
