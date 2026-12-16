<?php

namespace RavenDB\Documents\Session;

use RavenDB\Documents\Operations\Attachments\AttachmentIteratorResultArray;
use RavenDB\Documents\Operations\Attachments\CloseableAttachmentResult;

interface AttachmentsSessionOperationsInterface extends AttachmentsSessionOperationsBaseInterface
{
    /**
     * Check if attachment exists
     * @param ?string $documentId Document Id
     * @param ?string $name Attachment name
     * @return bool true, if attachment exists
     */
    function exists(?string $documentId, ?string $name): bool;


    /**
     * Returns the attachment by the document id or entity and attachment name,
     * or all attachments listed by an array of AttachmentRequest.
     *
     * @param object|string|array|null $idOrEntityOrAttachments
     * @param string|null $name
     * @return CloseableAttachmentResult|AttachmentIteratorResultArray
     */
    public function get(object|string|array|null $idOrEntityOrAttachments, ?string $name = null): CloseableAttachmentResult|AttachmentIteratorResultArray;

    /**
     * Returns a byte range (both ends inclusive) of the attachment by the document id or entity and attachment name.
     *
     * @param object|string|null $idOrEntity
     * @param string|null $name
     * @param int|null $from
     * @param int|null $to
     * @return CloseableAttachmentResult
     */
    public function getRange(object|string|null $idOrEntity, ?string $name, ?int $from, ?int $to): CloseableAttachmentResult;

    /**
     * Returns the revision attachment by the document id and attachment name.
     *
     * @param ?string $documentId Document Id
     * @param ?string $name Name of attachment
     * @param ?string $changeVector Change vector
     * @return CloseableAttachmentResult;
     */
    public function getRevision(?string $documentId, ?string $name, ?string $changeVector): CloseableAttachmentResult;
}
