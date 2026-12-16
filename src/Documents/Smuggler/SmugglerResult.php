<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SmugglerResult extends SmugglerProgressBase
{
    /** @var array<string>|null */
    #[SerializedName('Messages')]
    private ?array $messages = null;

    #[SerializedName('Elapsed')]
    private ?string $elapsed = null;

    #[SerializedName('LegacyLastDocumentEtag')]
    private ?string $legacyLastDocumentEtag = null;

    #[SerializedName('LegacyLastAttachmentEtag')]
    private ?string $legacyLastAttachmentEtag = null;

    /**
     * @return array<string>|null
     */
    public function getMessages(): ?array
    {
        return $this->messages;
    }

    /**
     * @param array<string>|null $messages
     */
    public function setMessages(?array $messages): void
    {
        $this->messages = $messages;
    }

    public function getMessage(): ?string
    {
        return empty($this->messages) ? null : $this->messages[array_key_last($this->messages)];
    }

    /**
     * Elapsed time as the server's TimeSpan string, for example 00:00:01.2345678.
     */
    public function getElapsed(): ?string
    {
        return $this->elapsed;
    }

    public function setElapsed(?string $elapsed): void
    {
        $this->elapsed = $elapsed;
    }

    public function getLegacyLastDocumentEtag(): ?string
    {
        return $this->legacyLastDocumentEtag;
    }

    public function setLegacyLastDocumentEtag(?string $legacyLastDocumentEtag): void
    {
        $this->legacyLastDocumentEtag = $legacyLastDocumentEtag;
    }

    public function getLegacyLastAttachmentEtag(): ?string
    {
        return $this->legacyLastAttachmentEtag;
    }

    public function setLegacyLastAttachmentEtag(?string $legacyLastAttachmentEtag): void
    {
        $this->legacyLastAttachmentEtag = $legacyLastAttachmentEtag;
    }

    public function getProgress(): SmugglerProgress
    {
        $progress = $this->createProgress();
        $progress->setDatabaseRecord($this->getDatabaseRecord());
        $progress->setDocuments($this->getDocuments());
        $progress->setRevisionDocuments($this->getRevisionDocuments());
        $progress->setTombstones($this->getTombstones());
        $progress->setConflicts($this->getConflicts());
        $progress->setIdentities($this->getIdentities());
        $progress->setIndexes($this->getIndexes());
        $progress->setCompareExchange($this->getCompareExchange());
        $progress->setSubscriptions($this->getSubscriptions());
        $progress->setReplicationHubCertificates($this->getReplicationHubCertificates());
        $progress->setCounters($this->getCounters());
        $progress->setTimeSeries($this->getTimeSeries());
        $progress->setCompareExchangeTombstones($this->getCompareExchangeTombstones());
        $progress->setTimeSeriesDeletedRanges($this->getTimeSeriesDeletedRanges());
        return $progress;
    }

    protected function createProgress(): SmugglerProgress
    {
        return new SmugglerProgress();
    }

    public function getLastEtag(): int
    {
        return max(array_map(fn(?CountsWithLastEtag $counts) => $counts?->getLastEtag() ?? 0, [
            $this->getDocuments(),
            $this->getRevisionDocuments(),
            $this->getTombstones(),
            $this->getConflicts(),
            $this->getCounters(),
            $this->getTimeSeries(),
            $this->getTimeSeriesDeletedRanges(),
        ]));
    }

    public function getLastRaftIndex(): int
    {
        return max($this->getIdentities()?->getLastEtag() ?? 0, $this->getCompareExchange()?->getLastEtag() ?? 0);
    }
}
