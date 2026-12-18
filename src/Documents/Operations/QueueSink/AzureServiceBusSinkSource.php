<?php

namespace RavenDB\Documents\Operations\QueueSink;

use RavenDB\Exceptions\IllegalArgumentException;

final class AzureServiceBusSinkSource
{
    private const SEPARATOR = ';';

    public static function queue(?string $queueName): string
    {
        self::assertNotBlank($queueName, "Queue name");
        self::assertNoSeparator($queueName, "Queue name");

        return $queueName;
    }

    public static function subscription(?string $topicName, ?string $subscriptionName): string
    {
        self::assertNotBlank($topicName, "Topic name");
        self::assertNotBlank($subscriptionName, "Subscription name");
        self::assertNoSeparator($topicName, "Topic name");
        self::assertNoSeparator($subscriptionName, "Subscription name");

        return $topicName . self::SEPARATOR . $subscriptionName;
    }

    private static function assertNotBlank(?string $value, string $label): void
    {
        if ($value === null || trim($value) === '') {
            throw new IllegalArgumentException($label . " must be non-empty.");
        }
    }

    private static function assertNoSeparator(string $value, string $label): void
    {
        if (str_contains($value, self::SEPARATOR)) {
            throw new IllegalArgumentException($label . " must not contain the '" . self::SEPARATOR . "' character.");
        }
    }
}
