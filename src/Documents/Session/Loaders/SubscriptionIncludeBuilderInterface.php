<?php

namespace RavenDB\Documents\Session\Loaders;

interface SubscriptionIncludeBuilderInterface extends SubscriptionTimeSeriesIncludeBuilderInterface
{
    public function includeDocuments(string $path): SubscriptionIncludeBuilderInterface;

    public function includeCounter(string $name): SubscriptionIncludeBuilderInterface;

    public function includeCounters(array $names): SubscriptionIncludeBuilderInterface;

    public function includeAllCounters(): SubscriptionIncludeBuilderInterface;
}
