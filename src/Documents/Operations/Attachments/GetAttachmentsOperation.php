<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Documents\Attachments\AttachmentType;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OperationInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class GetAttachmentsOperation implements OperationInterface
{
    /** @var AttachmentRequest[] */
    private array $attachments;
    private AttachmentType $type;

    /**
     * @param AttachmentRequest[] $attachments
     */
    public function __construct(array $attachments, AttachmentType $type)
    {
        $this->attachments = $attachments;
        $this->type = $type;
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new GetAttachmentsCommand($this->attachments, $this->type);
    }
}
