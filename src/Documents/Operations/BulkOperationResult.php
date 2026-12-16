<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Extensions\JsonExtensions;
use Symfony\Component\Serializer\Attribute\SerializedName;

class BulkOperationResult implements OperationResultInterface
{
    #[SerializedName('Total')]
    private ?int $total = null;
    #[SerializedName('DocumentsProcessed')]
    private ?int $documentsProcessed = null;
    #[SerializedName('AttachmentsProcessed')]
    private ?int $attachmentsProcessed = null;
    #[SerializedName('CountersProcessed')]
    private ?int $countersProcessed = null;
    #[SerializedName('TimeSeriesProcessed')]
    private ?int $timeSeriesProcessed = null;
    #[SerializedName('Query')]
    private ?string $query = null;
    // array<BulkOperationDetailsInterface> $details
    #[SerializedName('Details')]
    private ?BulkOperationDetailsArray $details = null;

    public function __construct()
    {
        $this->details = new BulkOperationDetailsArray();
    }

    public function getTotal(): ?int
    {
        return $this->total;
    }

    public function setTotal(?int $total): void
    {
        $this->total = $total;
    }

    public function getDocumentsProcessed(): ?int
    {
        return $this->documentsProcessed;
    }

    public function setDocumentsProcessed(?int $documentsProcessed): void
    {
        $this->documentsProcessed = $documentsProcessed;
    }

    public function getAttachmentsProcessed(): ?int
    {
        return $this->attachmentsProcessed;
    }

    public function setAttachmentsProcessed(?int $attachmentsProcessed): void
    {
        $this->attachmentsProcessed = $attachmentsProcessed;
    }

    public function getCountersProcessed(): ?int
    {
        return $this->countersProcessed;
    }

    public function setCountersProcessed(?int $countersProcessed): void
    {
        $this->countersProcessed = $countersProcessed;
    }

    public function getTimeSeriesProcessed(): ?int
    {
        return $this->timeSeriesProcessed;
    }

    public function setTimeSeriesProcessed(?int $timeSeriesProcessed): void
    {
        $this->timeSeriesProcessed = $timeSeriesProcessed;
    }

    public function getQuery(): ?string
    {
        return $this->query;
    }

    public function setQuery(?string $query): void
    {
        $this->query = $query;
    }

    public function getDetails(): ?BulkOperationDetailsArray
    {
        return $this->details;
    }

    public function setDetails(?BulkOperationDetailsArray $details): void
    {
        $this->details = $details;
    }

    public function getMessage(): ?string
    {
        return 'Processed ' . number_format($this->total ?? 0) . ' items.';
    }

    public function toJson(): array
    {
        $mapper = JsonExtensions::getDefaultMapper();
        $details = [];
        foreach ($this->details ?? [] as $detail) {
            $details[] = $mapper->normalize($detail);
        }

        return [
            'Total' => $this->total,
            'Message' => $this->getMessage(),
            'Details' => $details,
            'Query' => $this->query,
            'DocumentsProcessed' => $this->documentsProcessed,
            'AttachmentsProcessed' => $this->attachmentsProcessed,
            'CountersProcessed' => $this->countersProcessed,
            'TimeSeriesProcessed' => $this->timeSeriesProcessed,
        ];
    }

    public function isShouldPersist(): bool
    {
        return false;
    }

    public function canMerge(): bool
    {
        return true;
    }

    public function mergeWith(OperationResultInterface $result): void
    {
        if (!$result instanceof BulkOperationResult) {
            return;
        }

        $this->attachmentsProcessed = ($this->attachmentsProcessed ?? 0) + ($result->getAttachmentsProcessed() ?? 0);
        $this->countersProcessed = ($this->countersProcessed ?? 0) + ($result->getCountersProcessed() ?? 0);

        foreach ($result->getDetails() ?? [] as $detail) {
            $this->details->append($detail);
        }

        $this->documentsProcessed = ($this->documentsProcessed ?? 0) + ($result->getDocumentsProcessed() ?? 0);
        $this->timeSeriesProcessed = ($this->timeSeriesProcessed ?? 0) + ($result->getTimeSeriesProcessed() ?? 0);
        $this->total = ($this->total ?? 0) + ($result->getTotal() ?? 0);
    }
}
