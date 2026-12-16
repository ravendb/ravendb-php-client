<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OutgoingReplicationNetworkStats
{
    #[SerializedName("AttachmentOutputCount")]
    private ?int $attachmentOutputCount = null;

    #[SerializedName("AttachmentOutputSizeInBytes")]
    private ?int $attachmentOutputSizeInBytes = null;

    #[SerializedName("AttachmentStreamOutputCount")]
    private ?int $attachmentStreamOutputCount = null;

    #[SerializedName("AttachmentStreamOutputSizeInBytes")]
    private ?int $attachmentStreamOutputSizeInBytes = null;

    #[SerializedName("AttachmentTombstoneOutputCount")]
    private ?int $attachmentTombstoneOutputCount = null;

    #[SerializedName("AttachmentTombstoneOutputSizeInBytes")]
    private ?int $attachmentTombstoneOutputSizeInBytes = null;

    #[SerializedName("DocumentTombstoneOutputCount")]
    private ?int $documentTombstoneOutputCount = null;

    #[SerializedName("DocumentTombstoneOutputSizeInBytes")]
    private ?int $documentTombstoneOutputSizeInBytes = null;

    #[SerializedName("DocumentOutputCount")]
    private ?int $documentOutputCount = null;

    #[SerializedName("DocumentOutputSizeInBytes")]
    private ?int $documentOutputSizeInBytes = null;

    #[SerializedName("RevisionOutputCount")]
    private ?int $revisionOutputCount = null;

    #[SerializedName("RevisionOutputSizeInBytes")]
    private ?int $revisionOutputSizeInBytes = null;

    #[SerializedName("RevisionTombstoneOutputCount")]
    private ?int $revisionTombstoneOutputCount = null;

    #[SerializedName("RevisionTombstoneOutputSizeInBytes")]
    private ?int $revisionTombstoneOutputSizeInBytes = null;

    #[SerializedName("CounterOutputCount")]
    private ?int $counterOutputCount = null;

    #[SerializedName("CounterOutputSizeInBytes")]
    private ?int $counterOutputSizeInBytes = null;

    #[SerializedName("TimeSeriesSegmentsOutputCount")]
    private ?int $timeSeriesSegmentsOutputCount = null;

    #[SerializedName("TimeSeriesSegmentsSizeInBytes")]
    private ?int $timeSeriesSegmentsSizeInBytes = null;

    #[SerializedName("TimeSeriesDeletedRangeOutputCount")]
    private ?int $timeSeriesDeletedRangeOutputCount = null;

    #[SerializedName("TimeSeriesDeletedRangeOutputSizeInBytes")]
    private ?int $timeSeriesDeletedRangeOutputSizeInBytes = null;

    public function getAttachmentOutputCount(): ?int
    {
        return $this->attachmentOutputCount;
    }

    public function setAttachmentOutputCount(?int $attachmentOutputCount): void
    {
        $this->attachmentOutputCount = $attachmentOutputCount;
    }

    public function getAttachmentOutputSizeInBytes(): ?int
    {
        return $this->attachmentOutputSizeInBytes;
    }

    public function setAttachmentOutputSizeInBytes(?int $attachmentOutputSizeInBytes): void
    {
        $this->attachmentOutputSizeInBytes = $attachmentOutputSizeInBytes;
    }

    public function getAttachmentStreamOutputCount(): ?int
    {
        return $this->attachmentStreamOutputCount;
    }

    public function setAttachmentStreamOutputCount(?int $attachmentStreamOutputCount): void
    {
        $this->attachmentStreamOutputCount = $attachmentStreamOutputCount;
    }

    public function getAttachmentStreamOutputSizeInBytes(): ?int
    {
        return $this->attachmentStreamOutputSizeInBytes;
    }

    public function setAttachmentStreamOutputSizeInBytes(?int $attachmentStreamOutputSizeInBytes): void
    {
        $this->attachmentStreamOutputSizeInBytes = $attachmentStreamOutputSizeInBytes;
    }

    public function getAttachmentTombstoneOutputCount(): ?int
    {
        return $this->attachmentTombstoneOutputCount;
    }

    public function setAttachmentTombstoneOutputCount(?int $attachmentTombstoneOutputCount): void
    {
        $this->attachmentTombstoneOutputCount = $attachmentTombstoneOutputCount;
    }

    public function getAttachmentTombstoneOutputSizeInBytes(): ?int
    {
        return $this->attachmentTombstoneOutputSizeInBytes;
    }

    public function setAttachmentTombstoneOutputSizeInBytes(?int $attachmentTombstoneOutputSizeInBytes): void
    {
        $this->attachmentTombstoneOutputSizeInBytes = $attachmentTombstoneOutputSizeInBytes;
    }

    public function getDocumentTombstoneOutputCount(): ?int
    {
        return $this->documentTombstoneOutputCount;
    }

    public function setDocumentTombstoneOutputCount(?int $documentTombstoneOutputCount): void
    {
        $this->documentTombstoneOutputCount = $documentTombstoneOutputCount;
    }

    public function getDocumentTombstoneOutputSizeInBytes(): ?int
    {
        return $this->documentTombstoneOutputSizeInBytes;
    }

    public function setDocumentTombstoneOutputSizeInBytes(?int $documentTombstoneOutputSizeInBytes): void
    {
        $this->documentTombstoneOutputSizeInBytes = $documentTombstoneOutputSizeInBytes;
    }

    public function getDocumentOutputCount(): ?int
    {
        return $this->documentOutputCount;
    }

    public function setDocumentOutputCount(?int $documentOutputCount): void
    {
        $this->documentOutputCount = $documentOutputCount;
    }

    public function getDocumentOutputSizeInBytes(): ?int
    {
        return $this->documentOutputSizeInBytes;
    }

    public function setDocumentOutputSizeInBytes(?int $documentOutputSizeInBytes): void
    {
        $this->documentOutputSizeInBytes = $documentOutputSizeInBytes;
    }

    public function getRevisionOutputCount(): ?int
    {
        return $this->revisionOutputCount;
    }

    public function setRevisionOutputCount(?int $revisionOutputCount): void
    {
        $this->revisionOutputCount = $revisionOutputCount;
    }

    public function getRevisionOutputSizeInBytes(): ?int
    {
        return $this->revisionOutputSizeInBytes;
    }

    public function setRevisionOutputSizeInBytes(?int $revisionOutputSizeInBytes): void
    {
        $this->revisionOutputSizeInBytes = $revisionOutputSizeInBytes;
    }

    public function getRevisionTombstoneOutputCount(): ?int
    {
        return $this->revisionTombstoneOutputCount;
    }

    public function setRevisionTombstoneOutputCount(?int $revisionTombstoneOutputCount): void
    {
        $this->revisionTombstoneOutputCount = $revisionTombstoneOutputCount;
    }

    public function getRevisionTombstoneOutputSizeInBytes(): ?int
    {
        return $this->revisionTombstoneOutputSizeInBytes;
    }

    public function setRevisionTombstoneOutputSizeInBytes(?int $revisionTombstoneOutputSizeInBytes): void
    {
        $this->revisionTombstoneOutputSizeInBytes = $revisionTombstoneOutputSizeInBytes;
    }

    public function getCounterOutputCount(): ?int
    {
        return $this->counterOutputCount;
    }

    public function setCounterOutputCount(?int $counterOutputCount): void
    {
        $this->counterOutputCount = $counterOutputCount;
    }

    public function getCounterOutputSizeInBytes(): ?int
    {
        return $this->counterOutputSizeInBytes;
    }

    public function setCounterOutputSizeInBytes(?int $counterOutputSizeInBytes): void
    {
        $this->counterOutputSizeInBytes = $counterOutputSizeInBytes;
    }

    public function getTimeSeriesSegmentsOutputCount(): ?int
    {
        return $this->timeSeriesSegmentsOutputCount;
    }

    public function setTimeSeriesSegmentsOutputCount(?int $timeSeriesSegmentsOutputCount): void
    {
        $this->timeSeriesSegmentsOutputCount = $timeSeriesSegmentsOutputCount;
    }

    public function getTimeSeriesSegmentsSizeInBytes(): ?int
    {
        return $this->timeSeriesSegmentsSizeInBytes;
    }

    public function setTimeSeriesSegmentsSizeInBytes(?int $timeSeriesSegmentsSizeInBytes): void
    {
        $this->timeSeriesSegmentsSizeInBytes = $timeSeriesSegmentsSizeInBytes;
    }

    public function getTimeSeriesDeletedRangeOutputCount(): ?int
    {
        return $this->timeSeriesDeletedRangeOutputCount;
    }

    public function setTimeSeriesDeletedRangeOutputCount(?int $timeSeriesDeletedRangeOutputCount): void
    {
        $this->timeSeriesDeletedRangeOutputCount = $timeSeriesDeletedRangeOutputCount;
    }

    public function getTimeSeriesDeletedRangeOutputSizeInBytes(): ?int
    {
        return $this->timeSeriesDeletedRangeOutputSizeInBytes;
    }

    public function setTimeSeriesDeletedRangeOutputSizeInBytes(?int $timeSeriesDeletedRangeOutputSizeInBytes): void
    {
        $this->timeSeriesDeletedRangeOutputSizeInBytes = $timeSeriesDeletedRangeOutputSizeInBytes;
    }
}
