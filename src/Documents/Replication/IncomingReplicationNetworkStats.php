<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IncomingReplicationNetworkStats
{
    #[SerializedName("InputCount")]
    private ?int $inputCount = null;

    #[SerializedName("DocumentReadCount")]
    private ?int $documentReadCount = null;

    #[SerializedName("DocumentReadSizeInBytes")]
    private ?int $documentReadSizeInBytes = null;

    #[SerializedName("DocumentTombstoneReadCount")]
    private ?int $documentTombstoneReadCount = null;

    #[SerializedName("DocumentTombstoneReadSizeInBytes")]
    private ?int $documentTombstoneReadSizeInBytes = null;

    #[SerializedName("RevisionReadCount")]
    private ?int $revisionReadCount = null;

    #[SerializedName("RevisionReadSizeInBytes")]
    private ?int $revisionReadSizeInBytes = null;

    #[SerializedName("RevisionTombstoneReadCount")]
    private ?int $revisionTombstoneReadCount = null;

    #[SerializedName("RevisionTombstoneReadSizeInBytes")]
    private ?int $revisionTombstoneReadSizeInBytes = null;

    #[SerializedName("AttachmentReadCount")]
    private ?int $attachmentReadCount = null;

    #[SerializedName("AttachmentReadSizeInBytes")]
    private ?int $attachmentReadSizeInBytes = null;

    #[SerializedName("AttachmentStreamReadCount")]
    private ?int $attachmentStreamReadCount = null;

    #[SerializedName("AttachmentStreamReadSizeInBytes")]
    private ?int $attachmentStreamReadSizeInBytes = null;

    #[SerializedName("AttachmentTombstoneReadCount")]
    private ?int $attachmentTombstoneReadCount = null;

    #[SerializedName("AttachmentTombstoneReadSizeInBytes")]
    private ?int $attachmentTombstoneReadSizeInBytes = null;

    #[SerializedName("CounterReadCount")]
    private ?int $counterReadCount = null;

    #[SerializedName("CounterReadSizeInBytes")]
    private ?int $counterReadSizeInBytes = null;

    #[SerializedName("TimeSeriesReadCount")]
    private ?int $timeSeriesReadCount = null;

    #[SerializedName("TimeSeriesReadSizeInBytes")]
    private ?int $timeSeriesReadSizeInBytes = null;

    #[SerializedName("TimeSeriesDeletedRangeReadCount")]
    private ?int $timeSeriesDeletedRangeReadCount = null;

    #[SerializedName("TimeSeriesDeletedRangeReadSizeInBytes")]
    private ?int $timeSeriesDeletedRangeReadSizeInBytes = null;

    public function getInputCount(): ?int
    {
        return $this->inputCount;
    }

    public function setInputCount(?int $inputCount): void
    {
        $this->inputCount = $inputCount;
    }

    public function getDocumentReadCount(): ?int
    {
        return $this->documentReadCount;
    }

    public function setDocumentReadCount(?int $documentReadCount): void
    {
        $this->documentReadCount = $documentReadCount;
    }

    public function getDocumentReadSizeInBytes(): ?int
    {
        return $this->documentReadSizeInBytes;
    }

    public function setDocumentReadSizeInBytes(?int $documentReadSizeInBytes): void
    {
        $this->documentReadSizeInBytes = $documentReadSizeInBytes;
    }

    public function getDocumentTombstoneReadCount(): ?int
    {
        return $this->documentTombstoneReadCount;
    }

    public function setDocumentTombstoneReadCount(?int $documentTombstoneReadCount): void
    {
        $this->documentTombstoneReadCount = $documentTombstoneReadCount;
    }

    public function getDocumentTombstoneReadSizeInBytes(): ?int
    {
        return $this->documentTombstoneReadSizeInBytes;
    }

    public function setDocumentTombstoneReadSizeInBytes(?int $documentTombstoneReadSizeInBytes): void
    {
        $this->documentTombstoneReadSizeInBytes = $documentTombstoneReadSizeInBytes;
    }

    public function getRevisionReadCount(): ?int
    {
        return $this->revisionReadCount;
    }

    public function setRevisionReadCount(?int $revisionReadCount): void
    {
        $this->revisionReadCount = $revisionReadCount;
    }

    public function getRevisionReadSizeInBytes(): ?int
    {
        return $this->revisionReadSizeInBytes;
    }

    public function setRevisionReadSizeInBytes(?int $revisionReadSizeInBytes): void
    {
        $this->revisionReadSizeInBytes = $revisionReadSizeInBytes;
    }

    public function getRevisionTombstoneReadCount(): ?int
    {
        return $this->revisionTombstoneReadCount;
    }

    public function setRevisionTombstoneReadCount(?int $revisionTombstoneReadCount): void
    {
        $this->revisionTombstoneReadCount = $revisionTombstoneReadCount;
    }

    public function getRevisionTombstoneReadSizeInBytes(): ?int
    {
        return $this->revisionTombstoneReadSizeInBytes;
    }

    public function setRevisionTombstoneReadSizeInBytes(?int $revisionTombstoneReadSizeInBytes): void
    {
        $this->revisionTombstoneReadSizeInBytes = $revisionTombstoneReadSizeInBytes;
    }

    public function getAttachmentReadCount(): ?int
    {
        return $this->attachmentReadCount;
    }

    public function setAttachmentReadCount(?int $attachmentReadCount): void
    {
        $this->attachmentReadCount = $attachmentReadCount;
    }

    public function getAttachmentReadSizeInBytes(): ?int
    {
        return $this->attachmentReadSizeInBytes;
    }

    public function setAttachmentReadSizeInBytes(?int $attachmentReadSizeInBytes): void
    {
        $this->attachmentReadSizeInBytes = $attachmentReadSizeInBytes;
    }

    public function getAttachmentStreamReadCount(): ?int
    {
        return $this->attachmentStreamReadCount;
    }

    public function setAttachmentStreamReadCount(?int $attachmentStreamReadCount): void
    {
        $this->attachmentStreamReadCount = $attachmentStreamReadCount;
    }

    public function getAttachmentStreamReadSizeInBytes(): ?int
    {
        return $this->attachmentStreamReadSizeInBytes;
    }

    public function setAttachmentStreamReadSizeInBytes(?int $attachmentStreamReadSizeInBytes): void
    {
        $this->attachmentStreamReadSizeInBytes = $attachmentStreamReadSizeInBytes;
    }

    public function getAttachmentTombstoneReadCount(): ?int
    {
        return $this->attachmentTombstoneReadCount;
    }

    public function setAttachmentTombstoneReadCount(?int $attachmentTombstoneReadCount): void
    {
        $this->attachmentTombstoneReadCount = $attachmentTombstoneReadCount;
    }

    public function getAttachmentTombstoneReadSizeInBytes(): ?int
    {
        return $this->attachmentTombstoneReadSizeInBytes;
    }

    public function setAttachmentTombstoneReadSizeInBytes(?int $attachmentTombstoneReadSizeInBytes): void
    {
        $this->attachmentTombstoneReadSizeInBytes = $attachmentTombstoneReadSizeInBytes;
    }

    public function getCounterReadCount(): ?int
    {
        return $this->counterReadCount;
    }

    public function setCounterReadCount(?int $counterReadCount): void
    {
        $this->counterReadCount = $counterReadCount;
    }

    public function getCounterReadSizeInBytes(): ?int
    {
        return $this->counterReadSizeInBytes;
    }

    public function setCounterReadSizeInBytes(?int $counterReadSizeInBytes): void
    {
        $this->counterReadSizeInBytes = $counterReadSizeInBytes;
    }

    public function getTimeSeriesReadCount(): ?int
    {
        return $this->timeSeriesReadCount;
    }

    public function setTimeSeriesReadCount(?int $timeSeriesReadCount): void
    {
        $this->timeSeriesReadCount = $timeSeriesReadCount;
    }

    public function getTimeSeriesReadSizeInBytes(): ?int
    {
        return $this->timeSeriesReadSizeInBytes;
    }

    public function setTimeSeriesReadSizeInBytes(?int $timeSeriesReadSizeInBytes): void
    {
        $this->timeSeriesReadSizeInBytes = $timeSeriesReadSizeInBytes;
    }

    public function getTimeSeriesDeletedRangeReadCount(): ?int
    {
        return $this->timeSeriesDeletedRangeReadCount;
    }

    public function setTimeSeriesDeletedRangeReadCount(?int $timeSeriesDeletedRangeReadCount): void
    {
        $this->timeSeriesDeletedRangeReadCount = $timeSeriesDeletedRangeReadCount;
    }

    public function getTimeSeriesDeletedRangeReadSizeInBytes(): ?int
    {
        return $this->timeSeriesDeletedRangeReadSizeInBytes;
    }

    public function setTimeSeriesDeletedRangeReadSizeInBytes(?int $timeSeriesDeletedRangeReadSizeInBytes): void
    {
        $this->timeSeriesDeletedRangeReadSizeInBytes = $timeSeriesDeletedRangeReadSizeInBytes;
    }
}
