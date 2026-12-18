<?php

namespace RavenDB\Documents\Session;

use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RequestExecutor;

class SessionOptions
{
    private ?string $database = null;
    private bool $noTracking = false;
    private ?OptimisticConcurrencyMode $optimisticConcurrencyMode = null;
    private bool $noCaching = false;
    private ?RequestExecutor $requestExecutor = null;
    private TransactionMode $transactionMode;
    private ?bool $disableAtomicDocumentWritesInClusterWideTransaction = null;
    private ?ShardedBatchBehavior $shardedBatchBehavior = null;

    public function __construct()
    {
        $this->transactionMode = TransactionMode::singleNode();
    }

    public function getDatabase(): ?string
    {
        return $this->database;
    }

    public function setDatabase(?string $database): void
    {
        $this->database = $database;
    }

    public function isNoTracking(): bool
    {
        return $this->noTracking;
    }

    public function setNoTracking(bool $noTracking): void
    {
        if ($noTracking && $this->optimisticConcurrencyMode !== null && !$this->optimisticConcurrencyMode->isNone()) {
            throw new IllegalStateException("NoTracking cannot be set to true when OptimisticConcurrencyMode is " . $this->optimisticConcurrencyMode . ".");
        }

        $this->noTracking = $noTracking;
    }

    public function getOptimisticConcurrencyMode(): ?OptimisticConcurrencyMode
    {
        return $this->optimisticConcurrencyMode;
    }

    /**
     * Overrides DocumentConventions::getOptimisticConcurrencyMode() for this session.
     *
     * @throws IllegalStateException when the mode is not None and the session is cluster-wide or NoTracking
     */
    public function setOptimisticConcurrencyMode(?OptimisticConcurrencyMode $optimisticConcurrencyMode): void
    {
        if ($optimisticConcurrencyMode !== null && !$optimisticConcurrencyMode->isNone()) {
            if ($this->transactionMode->isClusterWide()) {
                throw new IllegalStateException("OptimisticConcurrencyMode cannot be set to " . $optimisticConcurrencyMode . " when TransactionMode is ClusterWide.");
            }

            if ($this->noTracking) {
                throw new IllegalStateException("OptimisticConcurrencyMode cannot be set to " . $optimisticConcurrencyMode . " when NoTracking is true.");
            }
        }

        $this->optimisticConcurrencyMode = $optimisticConcurrencyMode;
    }

    public function isNoCaching(): bool
    {
        return $this->noCaching;
    }

    public function setNoCaching(bool $noCaching): void
    {
        $this->noCaching = $noCaching;
    }

    public function getRequestExecutor(): ?RequestExecutor
    {
        return $this->requestExecutor;
    }

    public function setRequestExecutor(?RequestExecutor $requestExecutor): void
    {
        $this->requestExecutor = $requestExecutor;
    }

    public function getTransactionMode(): TransactionMode
    {
        return $this->transactionMode;
    }

    public function setTransactionMode(TransactionMode $transactionMode): void
    {
        if ($transactionMode->isClusterWide() && $this->optimisticConcurrencyMode !== null && !$this->optimisticConcurrencyMode->isNone()) {
            throw new IllegalStateException("OptimisticConcurrencyMode cannot be set to " . $this->optimisticConcurrencyMode . " when TransactionMode is ClusterWide.");
        }

        $this->transactionMode = $transactionMode;
    }

    public function isDisableAtomicDocumentWritesInClusterWideTransaction(): ?bool
    {
        return $this->disableAtomicDocumentWritesInClusterWideTransaction;
    }

    /**
     * EXPERT: Disable automatic atomic writes with cluster write transactions. If set to 'true',
     * will only consider explicitly added compare exchange values to validate cluster wide transactions.
     * @param bool $disableAtomicDocumentWritesInClusterWideTransaction disable atomic writes
     */
    public function setDisableAtomicDocumentWritesInClusterWideTransaction(
        ?bool $disableAtomicDocumentWritesInClusterWideTransaction
    ): void {
        $this->disableAtomicDocumentWritesInClusterWideTransaction =
            $disableAtomicDocumentWritesInClusterWideTransaction;
    }

    /**
     * EXPERT: Disable automatic atomic writes with cluster write transactions. If set to 'true',
     * will only consider explicitly added compare exchange values to validate cluster wide transactions.
     * @return bool disable atomic writes
     */
    public function getDisableAtomicDocumentWritesInClusterWideTransaction(): ?bool
    {
        return $this->disableAtomicDocumentWritesInClusterWideTransaction;
    }

    /**
     * Overrides DocumentConventions::getSharding()->getBatchBehavior() for this session.
     */
    public function getShardedBatchBehavior(): ?ShardedBatchBehavior
    {
        return $this->shardedBatchBehavior;
    }

    public function setShardedBatchBehavior(?ShardedBatchBehavior $shardedBatchBehavior): void
    {
        $this->shardedBatchBehavior = $shardedBatchBehavior;
    }
}
