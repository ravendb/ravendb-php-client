<?php

namespace RavenDB\Documents\Operations\Attachments;

class AttachmentIteratorResult
{
    private AttachmentDetails $details;
    private string $data;

    public function __construct(AttachmentDetails $details, string $data)
    {
        $this->details = $details;
        $this->data = $data;
    }

    public function getDetails(): AttachmentDetails
    {
        return $this->details;
    }

    public function getData(): string
    {
        return $this->data;
    }
}
