<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\VoidOperationInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\VoidRavenCommand;

class DeleteAttachmentsOperation implements VoidOperationInterface
{
    /** @var AttachmentRequest[] */
    private array $attachments;

    /**
     * @param AttachmentRequest[] $attachments
     */
    public function __construct(array $attachments)
    {
        $this->attachments = $attachments;
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): VoidRavenCommand
    {
        return new DeleteAttachmentsCommand($this->attachments);
    }
}
