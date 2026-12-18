<?php

namespace RavenDB\Documents\Changes;

use Closure;
use RavenDB\Primitives\CleanCloseable;

interface ChangesObservableInterface
{
    /**
     * Callbacks run only while DatabaseChanges::processChanges() pumps the connection.
     *
     * @param Closure(DatabaseChange): void $onNext
     * @param (Closure(\Throwable): void)|null $onError
     */
    public function subscribe(Closure $onNext, ?Closure $onError = null): CleanCloseable;

    public function ensureSubscribedNow(): void;
}
