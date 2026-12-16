<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Type\Duration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskPullReplicationAsHub extends OngoingTask
{
    #[SerializedName("DestinationUrl")]
    private ?string $destinationUrl = null;

    #[SerializedName("DestinationDatabase")]
    private ?string $destinationDatabase = null;

    #[SerializedName("DelayReplicationFor")]
    private ?Duration $delayReplicationFor = null;

    #[SerializedName("FromToString")]
    private ?string $fromToString = null;

    #[SerializedName("HandlerId")]
    private ?string $handlerId = null;

    #[SerializedName("LastAcceptedChangeVectorFromDestination")]
    private ?string $lastAcceptedChangeVectorFromDestination = null;

    #[SerializedName("SourceDatabaseChangeVector")]
    private ?string $sourceDatabaseChangeVector = null;

    #[SerializedName("LastSentEtag")]
    private ?int $lastSentEtag = null;

    #[SerializedName("LastDatabaseEtag")]
    private ?int $lastDatabaseEtag = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::pullReplicationAsHub());
    }

    public function getDestinationUrl(): ?string
    {
        return $this->destinationUrl;
    }

    public function setDestinationUrl(?string $destinationUrl): void
    {
        $this->destinationUrl = $destinationUrl;
    }

    public function getDestinationDatabase(): ?string
    {
        return $this->destinationDatabase;
    }

    public function setDestinationDatabase(?string $destinationDatabase): void
    {
        $this->destinationDatabase = $destinationDatabase;
    }

    public function getDelayReplicationFor(): ?Duration
    {
        return $this->delayReplicationFor;
    }

    public function setDelayReplicationFor(?Duration $delayReplicationFor): void
    {
        $this->delayReplicationFor = $delayReplicationFor;
    }

    public function getFromToString(): ?string
    {
        return $this->fromToString;
    }

    public function setFromToString(?string $fromToString): void
    {
        $this->fromToString = $fromToString;
    }

    public function getHandlerId(): ?string
    {
        return $this->handlerId;
    }

    public function setHandlerId(?string $handlerId): void
    {
        $this->handlerId = $handlerId;
    }

    public function getLastAcceptedChangeVectorFromDestination(): ?string
    {
        return $this->lastAcceptedChangeVectorFromDestination;
    }

    public function setLastAcceptedChangeVectorFromDestination(?string $lastAcceptedChangeVectorFromDestination): void
    {
        $this->lastAcceptedChangeVectorFromDestination = $lastAcceptedChangeVectorFromDestination;
    }

    public function getSourceDatabaseChangeVector(): ?string
    {
        return $this->sourceDatabaseChangeVector;
    }

    public function setSourceDatabaseChangeVector(?string $sourceDatabaseChangeVector): void
    {
        $this->sourceDatabaseChangeVector = $sourceDatabaseChangeVector;
    }

    public function getLastSentEtag(): ?int
    {
        return $this->lastSentEtag;
    }

    public function setLastSentEtag(?int $lastSentEtag): void
    {
        $this->lastSentEtag = $lastSentEtag;
    }

    public function getLastDatabaseEtag(): ?int
    {
        return $this->lastDatabaseEtag;
    }

    public function setLastDatabaseEtag(?int $lastDatabaseEtag): void
    {
        $this->lastDatabaseEtag = $lastDatabaseEtag;
    }
}
