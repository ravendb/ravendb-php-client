<?php

namespace RavenDB\Documents\BulkInsert;

class AttachmentsBulkInsert
{
    private BulkInsertOperation $operation;
    private string $id;

    public function __construct(BulkInsertOperation $operation, string $id)
    {
        $this->operation = $operation;
        $this->id = $id;
    }

    /**
     * @param string|resource $stream
     */
    public function store(string $name, mixed $stream, ?string $contentType = null): void
    {
        $bytes = is_resource($stream) ? stream_get_contents($stream) : $stream;
        $this->operation->storeAttachment($this->id, $name, $bytes, $contentType);
    }
}
