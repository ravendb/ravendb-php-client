<?php

namespace RavenDB\Documents\Session;

use RavenDB\Documents\Commands\Batches\BatchTrackChangesCommandData;

class TrackedEntitiesHolder
{
    /** @var array<string, array{string, ?string}> id and change vector by lower-cased id */
    private array $trackedEntities = [];

    /** @var array<string, array{string, ?string}>|null explicit registrations, a null change vector disables the check */
    private ?array $forcedEntities = null;

    public function __construct(private readonly bool $shouldTrack)
    {
    }

    public function forceRegister(string $id, ?string $changeVector): void
    {
        $this->forcedEntities[strtolower($id)] = [$id, $changeVector];
    }

    public function clearForcedRegistrations(): void
    {
        $this->forcedEntities = null;
    }

    public function tryRemove(?string $id): void
    {
        if ($this->shouldTrack && $id !== null) {
            unset($this->trackedEntities[strtolower($id)]);
        }
    }

    public function tryAdd(?string $id, ?string $changeVector): void
    {
        if ($this->shouldTrack && $id !== null && !array_key_exists(strtolower($id), $this->trackedEntities)) {
            $this->trackedEntities[strtolower($id)] = [$id, $changeVector];
        }
    }

    public function set(string $id, ?string $changeVector): void
    {
        if ($this->shouldTrack) {
            $this->trackedEntities[strtolower($id)] = [$id, $changeVector];
        }
    }

    public function tryUpdate(string $id, ?string $changeVector): void
    {
        if ($this->shouldTrack && array_key_exists(strtolower($id), $this->trackedEntities)) {
            $this->trackedEntities[strtolower($id)] = [$id, $changeVector];
        }
    }

    public function contains(string $id): bool
    {
        return array_key_exists(strtolower($id), $this->trackedEntities);
    }

    public function clear(): void
    {
        $this->trackedEntities = [];
        $this->forcedEntities = null;
    }

    public function prepareForEntitiesTrack(SaveChangesData $result): void
    {
        $entitiesToCheck = array_diff_key($this->trackedEntities, $result->getIdsAlreadyCheckedForConcurrency());

        foreach ($this->forcedEntities ?? [] as $key => $forced) {
            if ($forced[1] === null) {
                unset($entitiesToCheck[$key]);
            } else {
                $entitiesToCheck[$key] = $forced;
            }
        }

        if (empty($entitiesToCheck)) {
            return;
        }

        $result->insertSessionCommandAtStart(
            new BatchTrackChangesCommandData(array_column($entitiesToCheck, 1, 0))
        );
    }
}
