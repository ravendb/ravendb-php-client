<?php

namespace RavenDB\Documents\Changes;

use Throwable;

class DatabaseConnectionState
{
    private int $value = 0;
    /** @var array<int, ChangesObservable> */
    private array $observables = [];
    private ?Throwable $lastException = null;
    private bool $disposed = false;

    /**
     * @param string[]|null $values
     */
    public function __construct(
        public readonly string $name,
        public readonly string $watchCommand,
        public readonly string $unwatchCommand,
        public readonly ?string $param,
        public readonly ?array $values = null
    ) {
    }

    public function inc(): int
    {
        return ++$this->value;
    }

    public function dec(): int
    {
        return --$this->value;
    }

    public function register(ChangesObservable $observable): void
    {
        $this->observables[spl_object_id($observable)] = $observable;
    }

    public function unregister(ChangesObservable $observable): void
    {
        unset($this->observables[spl_object_id($observable)]);
    }

    public function send(DatabaseChange $change): void
    {
        foreach ($this->observables as $observable) {
            $observable->send($change);
        }
    }

    public function error(Throwable $e): void
    {
        $this->lastException = $e;

        foreach ($this->observables as $observable) {
            $observable->error($e);
        }
    }

    public function connected(): void
    {
        $this->lastException = null;
    }

    public function getLastException(): ?Throwable
    {
        return $this->lastException;
    }

    public function isDisposed(): bool
    {
        return $this->disposed;
    }

    public function dispose(): void
    {
        $this->disposed = true;
        $this->observables = [];
    }
}
