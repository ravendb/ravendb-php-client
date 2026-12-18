<?php

namespace RavenDB\ServerWide\Sharding;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShardingConfiguration
{
    #[SerializedName("Orchestrator")]
    private ?OrchestratorConfiguration $orchestrator = null;

    #[SerializedName("Shards")]
    private ?DatabaseTopologyMap $shards = null;

    #[SerializedName("BucketRanges")]
    private ?ShardBucketRangeList $bucketRanges = null;

    #[SerializedName("Prefixed")]
    private ?PrefixedShardingSettingList $prefixed = null;

    #[SerializedName("BucketMigrations")]
    private ?ShardBucketMigrationMap $bucketMigrations = null;

    #[SerializedName("MigrationCutOffIndex")]
    private int $migrationCutOffIndex = 0;

    #[SerializedName("DatabaseId")]
    private ?string $databaseId = null;

    public function __construct()
    {
        $this->bucketRanges = new ShardBucketRangeList();
    }

    public function getOrchestrator(): ?OrchestratorConfiguration
    {
        return $this->orchestrator;
    }

    public function setOrchestrator(?OrchestratorConfiguration $orchestrator): void
    {
        $this->orchestrator = $orchestrator;
    }

    public function getShards(): ?DatabaseTopologyMap
    {
        return $this->shards;
    }

    public function setShards(null|DatabaseTopologyMap|array $shards): void
    {
        $this->shards = is_array($shards) ? DatabaseTopologyMap::fromArray($shards) : $shards;
    }

    public function getBucketRanges(): ?ShardBucketRangeList
    {
        return $this->bucketRanges;
    }

    public function setBucketRanges(null|ShardBucketRangeList|array $bucketRanges): void
    {
        $this->bucketRanges = is_array($bucketRanges) ? ShardBucketRangeList::fromArray($bucketRanges) : $bucketRanges;
    }

    public function getPrefixed(): ?PrefixedShardingSettingList
    {
        return $this->prefixed;
    }

    public function setPrefixed(null|PrefixedShardingSettingList|array $prefixed): void
    {
        $this->prefixed = is_array($prefixed) ? PrefixedShardingSettingList::fromArray($prefixed) : $prefixed;
    }

    public function getBucketMigrations(): ?ShardBucketMigrationMap
    {
        return $this->bucketMigrations;
    }

    public function setBucketMigrations(null|ShardBucketMigrationMap|array $bucketMigrations): void
    {
        $this->bucketMigrations = is_array($bucketMigrations) ? ShardBucketMigrationMap::fromArray($bucketMigrations) : $bucketMigrations;
    }

    public function getMigrationCutOffIndex(): int
    {
        return $this->migrationCutOffIndex;
    }

    public function setMigrationCutOffIndex(int $migrationCutOffIndex): void
    {
        $this->migrationCutOffIndex = $migrationCutOffIndex;
    }

    public function getDatabaseId(): ?string
    {
        return $this->databaseId;
    }

    public function setDatabaseId(?string $databaseId): void
    {
        $this->databaseId = $databaseId;
    }
}
