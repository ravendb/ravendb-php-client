<?php

namespace RavenDB\Documents\Session;

use RavenDB\Documents\Attachments\AttachmentType;
use RavenDB\Documents\Commands\HeadAttachmentCommand;
use RavenDB\Documents\Operations\Attachments\AttachmentIteratorResultArray;
use RavenDB\Documents\Operations\Attachments\CloseableAttachmentResult;
use RavenDB\Documents\Operations\Attachments\GetAttachmentOperation;
use RavenDB\Documents\Operations\Attachments\GetAttachmentsOperation;
use RavenDB\Exceptions\IllegalArgumentException;

class DocumentSessionAttachments extends DocumentSessionAttachmentsBase implements AttachmentsSessionOperationsInterface
{
    public function __construct(?InMemoryDocumentSessionOperations $session)
    {
        parent::__construct($session);
    }

    /**
     * Check if attachment exists
     * @param ?string $documentId Document Id
     * @param ?string $name Attachment name
     * @return bool true, if attachment exists
     */
    public function exists(?string $documentId, ?string $name): bool
    {
        $command = new HeadAttachmentCommand($documentId, $name, null);
        $this->session->incrementRequestCount();
        $this->requestExecutor->execute($command, $this->sessionInfo);
        return $command->getResult() != null;
    }


    /**
     * @param object|string|array|null $idOrEntityOrAttachments
     * @param string|null $name
     * @return CloseableAttachmentResult|AttachmentIteratorResultArray
     */
    public function get(object|string|array|null $idOrEntityOrAttachments, ?string $name = null): CloseableAttachmentResult|AttachmentIteratorResultArray
    {
        if (is_array($idOrEntityOrAttachments)) {
            $operation = new GetAttachmentsOperation($idOrEntityOrAttachments, AttachmentType::document());
            $this->session->incrementRequestCount();
            return $this->session->getOperations()->send($operation, $this->sessionInfo);
        }

        return $this->getRange($idOrEntityOrAttachments, $name, null, null);
    }

    public function getRange(object|string|null $idOrEntity, ?string $name, ?int $from, ?int $to): CloseableAttachmentResult
    {
        if (is_object($idOrEntity)) {
            $document = $this->session->documentsByEntity->get($idOrEntity);
            if ($document == null) {
                $this->throwEntityNotInSessionOrMissingId($idOrEntity);
            }
            $idOrEntity = $document->getId();
        }

        if (!is_string($idOrEntity)) {
            throw new IllegalArgumentException('Wrong argument type');
        }

        $operation = new GetAttachmentOperation($idOrEntity, $name, AttachmentType::document(), null, $from, $to);
        $this->session->incrementRequestCount();
        return $this->session->getOperations()->send($operation, $this->sessionInfo);
    }

    public function getRevision(?string $documentId, ?string $name, ?string $changeVector): CloseableAttachmentResult
    {
        $operation = new GetAttachmentOperation($documentId, $name, AttachmentType::revision(), $changeVector);
        $this->session->incrementRequestCount();
        return $this->session->getOperations()->send($operation, $this->sessionInfo);
    }
}
