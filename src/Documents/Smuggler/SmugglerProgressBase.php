<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Documents\Operations\OperationProgressInterface;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\Extensions\JsonExtensions;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class SmugglerProgressBase implements OperationProgressInterface
{
    #[SerializedName('DatabaseRecord')]
    private ?DatabaseRecordProgress $databaseRecord = null;
    #[SerializedName('Documents')]
    private ?CountsWithSkippedCountAndLastEtagAndAttachments $documents = null;
    #[SerializedName('RevisionDocuments')]
    private ?CountsWithSkippedCountAndLastEtagAndAttachments $revisionDocuments = null;
    #[SerializedName('Tombstones')]
    private ?CountsWithLastEtag $tombstones = null;
    #[SerializedName('Conflicts')]
    private ?CountsWithLastEtag $conflicts = null;
    #[SerializedName('Identities')]
    private ?CountsWithLastEtag $identities = null;
    #[SerializedName('Indexes')]
    private ?Counts $indexes = null;
    #[SerializedName('CompareExchange')]
    private ?CountsWithLastEtag $compareExchange = null;
    #[SerializedName('Subscriptions')]
    private ?Counts $subscriptions = null;
    #[SerializedName('ReplicationHubCertificates')]
    private ?Counts $replicationHubCertificates = null;
    #[SerializedName('Counters')]
    private ?CountsWithSkippedCountAndLastEtag $counters = null;
    #[SerializedName('TimeSeries')]
    private ?CountsWithSkippedCountAndLastEtag $timeSeries = null;
    #[SerializedName('CompareExchangeTombstones')]
    private ?Counts $compareExchangeTombstones = null;
    #[SerializedName('TimeSeriesDeletedRanges')]
    private ?CountsWithSkippedCountAndLastEtag $timeSeriesDeletedRanges = null;

    public function getDatabaseRecord(): ?DatabaseRecordProgress
    {
        return $this->databaseRecord;
    }

    public function setDatabaseRecord(?DatabaseRecordProgress $databaseRecord): void
    {
        $this->databaseRecord = $databaseRecord;
    }

    public function getDocuments(): ?CountsWithSkippedCountAndLastEtagAndAttachments
    {
        return $this->documents;
    }

    public function setDocuments(?CountsWithSkippedCountAndLastEtagAndAttachments $documents): void
    {
        $this->documents = $documents;
    }

    public function getRevisionDocuments(): ?CountsWithSkippedCountAndLastEtagAndAttachments
    {
        return $this->revisionDocuments;
    }

    public function setRevisionDocuments(?CountsWithSkippedCountAndLastEtagAndAttachments $revisionDocuments): void
    {
        $this->revisionDocuments = $revisionDocuments;
    }

    public function getTombstones(): ?CountsWithLastEtag
    {
        return $this->tombstones;
    }

    public function setTombstones(?CountsWithLastEtag $tombstones): void
    {
        $this->tombstones = $tombstones;
    }

    public function getConflicts(): ?CountsWithLastEtag
    {
        return $this->conflicts;
    }

    public function setConflicts(?CountsWithLastEtag $conflicts): void
    {
        $this->conflicts = $conflicts;
    }

    public function getIdentities(): ?CountsWithLastEtag
    {
        return $this->identities;
    }

    public function setIdentities(?CountsWithLastEtag $identities): void
    {
        $this->identities = $identities;
    }

    public function getIndexes(): ?Counts
    {
        return $this->indexes;
    }

    public function setIndexes(?Counts $indexes): void
    {
        $this->indexes = $indexes;
    }

    public function getCompareExchange(): ?CountsWithLastEtag
    {
        return $this->compareExchange;
    }

    public function setCompareExchange(?CountsWithLastEtag $compareExchange): void
    {
        $this->compareExchange = $compareExchange;
    }

    public function getSubscriptions(): ?Counts
    {
        return $this->subscriptions;
    }

    public function setSubscriptions(?Counts $subscriptions): void
    {
        $this->subscriptions = $subscriptions;
    }

    public function getReplicationHubCertificates(): ?Counts
    {
        return $this->replicationHubCertificates;
    }

    public function setReplicationHubCertificates(?Counts $replicationHubCertificates): void
    {
        $this->replicationHubCertificates = $replicationHubCertificates;
    }

    public function getCounters(): ?CountsWithSkippedCountAndLastEtag
    {
        return $this->counters;
    }

    public function setCounters(?CountsWithSkippedCountAndLastEtag $counters): void
    {
        $this->counters = $counters;
    }

    public function getTimeSeries(): ?CountsWithSkippedCountAndLastEtag
    {
        return $this->timeSeries;
    }

    public function setTimeSeries(?CountsWithSkippedCountAndLastEtag $timeSeries): void
    {
        $this->timeSeries = $timeSeries;
    }

    public function getCompareExchangeTombstones(): ?Counts
    {
        return $this->compareExchangeTombstones;
    }

    public function setCompareExchangeTombstones(?Counts $compareExchangeTombstones): void
    {
        $this->compareExchangeTombstones = $compareExchangeTombstones;
    }

    public function getTimeSeriesDeletedRanges(): ?CountsWithSkippedCountAndLastEtag
    {
        return $this->timeSeriesDeletedRanges;
    }

    public function setTimeSeriesDeletedRanges(?CountsWithSkippedCountAndLastEtag $timeSeriesDeletedRanges): void
    {
        $this->timeSeriesDeletedRanges = $timeSeriesDeletedRanges;
    }

    public function toJson(): array
    {
        return JsonExtensions::getDefaultMapper()->normalize($this);
    }

    public function clone(): OperationProgressInterface
    {
        throw new UnsupportedOperationException();
    }

    public function canMerge(): bool
    {
        return false;
    }

    public function mergeWith(OperationProgressInterface $progress): void
    {
        throw new UnsupportedOperationException();
    }
}
