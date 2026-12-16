<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OperationInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class PutAttachmentOperation implements OperationInterface
{
    private ?string $documentId = null;
    private ?string $name = null;
    private $stream = null;
    private ?string $contentType = null;
    private ?string $changeVector = null;
    private ?RemoteAttachmentParameters $remoteParameters = null;

    /**
     * @param string|null $documentId
     * @param string|StoreAttachmentParameters|null $nameOrParameters
     * @param mixed $stream
     * @param string|null $contentType
     * @param string|null $changeVector
     * @param RemoteAttachmentParameters|null $remoteParameters
     */
    public function __construct(?string $documentId, string|StoreAttachmentParameters|null $nameOrParameters, $stream = null, ?string $contentType = null, ?string $changeVector = null, ?RemoteAttachmentParameters $remoteParameters = null)
    {
        $this->documentId = $documentId;

        if ($nameOrParameters instanceof StoreAttachmentParameters) {
            $this->name = $nameOrParameters->getName();
            $this->stream = $nameOrParameters->getStream();
            $this->contentType = $nameOrParameters->getContentType();
            $this->changeVector = $nameOrParameters->getChangeVector();
            $this->remoteParameters = $nameOrParameters->getRemoteParameters();
            return;
        }

        $this->name = $nameOrParameters;
        $this->stream = $stream;
        $this->contentType = $contentType;
        $this->changeVector = $changeVector;
        $this->remoteParameters = $remoteParameters;
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new PutAttachmentCommand($this->documentId, $this->name, $this->stream, $this->contentType, $this->changeVector, $this->remoteParameters);
    }
}
