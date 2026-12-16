<?php

namespace RavenDB\Documents\Subscriptions;

class GetSubscriptionsResult
{
    /** @var SubscriptionState[] */
    private array $results = [];

    /**
     * @return SubscriptionState[]
     */
    public function getResults(): array
    {
        return $this->results;
    }

    /**
     * @param SubscriptionState[] $results
     */
    public function setResults(array $results): void
    {
        $this->results = $results;
    }
}
