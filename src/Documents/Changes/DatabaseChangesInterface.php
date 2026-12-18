<?php

namespace RavenDB\Documents\Changes;

use Closure;
use RavenDB\Type\Duration;

/**
 * Blocking Changes API for CLI processes: there is no event loop, so notifications are read and
 * subscriber callbacks run only inside processChanges().
 */
interface DatabaseChangesInterface extends
    DocumentChangesInterface,
    IndexChangesInterface,
    CounterChangesInterface,
    TimeSeriesChangesInterface,
    ConnectableChangesInterface
{
    /**
     * Reads notifications and runs subscriber callbacks until the timeout passes, $until returns true or the
     * changes are closed. A zero timeout only dispatches notifications already read. Exceptions thrown by
     * callbacks propagate to the caller.
     *
     * @param (Closure(): bool)|null $until checked before every read
     * @return bool whether $until was satisfied
     */
    public function processChanges(Duration $timeout, ?Closure $until = null): bool;
}
