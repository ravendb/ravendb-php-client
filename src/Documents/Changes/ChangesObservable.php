<?php

namespace RavenDB\Documents\Changes;

use Closure;
use RavenDB\Primitives\CleanCloseable;
use RavenDB\Primitives\SimpleClosable;
use Throwable;

class ChangesObservable implements ChangesObservableInterface
{
    /** @var array<int, array{Closure, ?Closure}> */
    private array $observers = [];
    private int $nextObserverId = 0;

    /**
     * @param class-string<DatabaseChange> $changeClass
     * @param Closure(DatabaseChange): bool $filter
     */
    public function __construct(
        private readonly DatabaseChanges $changes,
        private DatabaseConnectionState $connectionState,
        private readonly string $changeClass,
        private readonly Closure $filter
    ) {
    }

    public function subscribe(Closure $onNext, ?Closure $onError = null): CleanCloseable
    {
        if ($this->connectionState->isDisposed()) {
            $this->connectionState = $this->changes->reviveConnectionState($this->connectionState);
        }

        $observerId = $this->nextObserverId++;
        $first = empty($this->observers);
        $this->observers[$observerId] = [$onNext, $onError];

        $this->connectionState->inc();
        if ($first) {
            $this->connectionState->register($this);
        }

        $closable = new SimpleClosable();
        $closable->setCloseMethod(fn () => $this->unsubscribe($observerId));
        return $closable;
    }

    private function unsubscribe(int $observerId): void
    {
        if (!array_key_exists($observerId, $this->observers)) {
            return;
        }

        unset($this->observers[$observerId]);
        if (empty($this->observers)) {
            $this->connectionState->unregister($this);
        }

        if ($this->connectionState->dec() === 0) {
            $this->changes->releaseConnectionState($this->connectionState);
        }
    }

    public function send(DatabaseChange $change): void
    {
        if (!$change instanceof $this->changeClass) {
            return;
        }

        try {
            if (!($this->filter)($change)) {
                return;
            }
        } catch (Throwable $e) {
            $this->error($e);
            return;
        }

        foreach ($this->observers as [$onNext]) {
            $onNext($change);
        }
    }

    public function error(Throwable $e): void
    {
        foreach ($this->observers as [, $onError]) {
            if ($onError !== null) {
                $onError($e);
            }
        }
    }

    public function ensureSubscribedNow(): void
    {
        $this->changes->ensureSubscribedNow($this->connectionState);
    }
}
