<?php

namespace RavenDB\Documents\Changes;

interface CounterChangesInterface
{
    public function forAllCounters(): ChangesObservableInterface;

    public function forCounter(string $counterName): ChangesObservableInterface;

    public function forCounterOfDocument(string $documentId, string $counterName): ChangesObservableInterface;

    public function forCountersOfDocument(string $documentId): ChangesObservableInterface;
}
