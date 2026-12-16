<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\StreamedHttpResponse;

class StreamResultResponse
{
    private StreamedHttpResponse $response;

    public function __construct(StreamedHttpResponse $response)
    {
        $this->response = $response;
    }

    public function getResponse(): StreamedHttpResponse
    {
        return $this->response;
    }

    /**
     * @return resource
     */
    public function getStream()
    {
        return $this->response->getBody();
    }
}
