<?php

namespace RavenDB\Primitives;

use Closure;

class Timer implements CleanCloseable
{
    private Closure $action;
    private Closure $clock;
    private ?int $periodInMs = null;
    private ?float $dueAt = null;

    public function __construct(Closure $action, int $dueTimeInMs, ?int $periodInMs, Closure $clock)
    {
        $this->action = $action;
        $this->clock = $clock;
        $this->change($dueTimeInMs, $periodInMs);
    }

    public function change(int $dueTimeInMs, ?int $periodInMs = null): void
    {
        $this->periodInMs = $periodInMs;
        $this->dueAt = ($this->clock)() + $dueTimeInMs;
    }

    public function runIfDue(): void
    {
        if ($this->dueAt === null || ($this->clock)() < $this->dueAt) {
            return;
        }

        $this->dueAt = $this->periodInMs !== null ? ($this->clock)() + $this->periodInMs : null;
        ($this->action)();
    }

    public function close(): void
    {
        $this->dueAt = null;
    }

    public static function monotonicClock(): Closure
    {
        return fn(): float => hrtime(true) / 1_000_000;
    }
}
