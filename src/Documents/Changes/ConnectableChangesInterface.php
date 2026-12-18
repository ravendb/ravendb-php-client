<?php

namespace RavenDB\Documents\Changes;

use Closure;
use RavenDB\Primitives\CleanCloseable;

interface ConnectableChangesInterface extends CleanCloseable
{
    public function isConnected(): bool;

    public function ensureConnectedNow(): static;

    /**
     * @param Closure(object $sender, \RavenDB\Primitives\EventArgs $args): void $handler receives OnReconnect after each successful connect
     */
    public function addConnectionStatusChangedListener(Closure $handler): void;

    public function removeConnectionStatusChangedListener(Closure $handler): void;

    /**
     * @param Closure(\Throwable): void $handler
     */
    public function addOnErrorListener(Closure $handler): void;

    public function removeOnErrorListener(Closure $handler): void;
}
