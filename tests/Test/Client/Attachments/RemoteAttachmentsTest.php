<?php

namespace tests\RavenDB\Test\Client\Attachments;

use DateTime;
use DateTimeZone;
use RavenDB\Documents\Attachments\RemoteAttachmentsAzureSettings;
use RavenDB\Documents\Attachments\RemoteAttachmentsConfiguration;
use RavenDB\Documents\Attachments\RemoteAttachmentsDestinationConfiguration;
use RavenDB\Documents\Attachments\RemoteAttachmentsDestinationConfigurationMap;
use RavenDB\Documents\Attachments\RemoteAttachmentsS3Settings;
use RavenDB\Documents\Attachments\AttachmentType;
use RavenDB\Documents\Operations\Attachments\GetAttachmentOperation;
use RavenDB\Documents\Operations\Attachments\PutAttachmentOperation;
use RavenDB\Documents\Operations\Attachments\RemoteAttachmentParameters;
use RavenDB\Documents\Operations\Attachments\Remote\ConfigureRemoteAttachmentsOperation;
use RavenDB\Documents\Operations\Attachments\Remote\GetRemoteAttachmentsConfigurationOperation;
use RavenDB\Documents\Operations\Attachments\StoreAttachmentParameters;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Extensions\JsonExtensions;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class RemoteAttachmentsTest extends RemoteTestBase
{
    private function skipBeforeRemoteAttachments(): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), '7.2', '<')) {
            $this->markTestSkipped("Remote attachments require RavenDB 7.2 or later.");
        }
    }

    private static function s3Destination(string $bucketName, bool $disabled = false): RemoteAttachmentsDestinationConfiguration
    {
        $s3Settings = new RemoteAttachmentsS3Settings();
        $s3Settings->setBucketName($bucketName);

        $destination = new RemoteAttachmentsDestinationConfiguration();
        $destination->setS3Settings($s3Settings);
        $destination->setDisabled($disabled);
        return $destination;
    }

    private static function azureDestination(bool $disabled = false): RemoteAttachmentsDestinationConfiguration
    {
        $azureSettings = new RemoteAttachmentsAzureSettings();
        $azureSettings->setAccountName("testAzureAccount");
        $azureSettings->setStorageContainer("testAzureContainer");

        $destination = new RemoteAttachmentsDestinationConfiguration();
        $destination->setAzureSettings($azureSettings);
        $destination->setDisabled($disabled);
        return $destination;
    }

    private static function configuration(array $destinations, ?int $checkFrequencyInSec = null, ?int $maxItemsToProcess = null): RemoteAttachmentsConfiguration
    {
        $configuration = new RemoteAttachmentsConfiguration();
        $configuration->getDestinations()->setNullAllowed(true);
        foreach ($destinations as $key => $destination) {
            $configuration->getDestinations()->offsetSet($key, $destination);
        }
        $configuration->setCheckFrequencyInSec($checkFrequencyInSec);
        $configuration->setMaxItemsToProcess($maxItemsToProcess);
        return $configuration;
    }

    private function assertConfigurationRejected(RemoteAttachmentsConfiguration $configuration, string $expectedMessage): void
    {
        try {
            new ConfigureRemoteAttachmentsOperation($configuration);
            $this->fail("Expected IllegalStateException containing: " . $expectedMessage);
        } catch (IllegalStateException $e) {
            $this->assertStringContainsString($expectedMessage, $e->getMessage());
        }
    }

    public function testCanAssertRemoteAttachmentsConfiguration(): void
    {
        foreach ([true, false] as $disabled) {
            $bothUploaders = self::s3Destination("testS3Bucket", $disabled);
            $bothUploaders->setAzureSettings(self::azureDestination()->getAzureSettings());

            $this->assertConfigurationRejected(
                self::configuration(["test" => $bothUploaders], 1000),
                "Only one uploader for RemoteAttachmentsConfiguration can be configured."
            );

            $this->assertConfigurationRejected(
                self::configuration(["test" => self::s3Destination("testS3Bucket", $disabled)], 0),
                "Remote attachments check frequency must be greater than 0."
            );

            $this->assertConfigurationRejected(
                self::configuration(["test" => self::s3Destination("testS3Bucket", $disabled)], 1, 0),
                "Max items to process must be greater than 0."
            );

            $noUploader = new RemoteAttachmentsDestinationConfiguration();
            $noUploader->setDisabled($disabled);
            $this->assertConfigurationRejected(
                self::configuration(["test" => $noUploader], 1, 1),
                "Exactly one uploader for RemoteAttachmentsConfiguration must be configured."
            );

            $this->assertConfigurationRejected(
                self::configuration(["S3-Users" => null], 1000),
                "Destination configuration for key S3-Users is null"
            );
        }

        $this->assertConfigurationRejected(
            self::configuration(["test" => self::s3Destination("testS3Bucket"), "TEST" => self::azureDestination()], 1),
            "Destination key 'TEST' is duplicate. Duplicate keys are not allowed in remote attachments configuration"
        );
    }

    public function testRemoteAttachmentsConfigurationUsesServerFieldNames(): void
    {
        $configuration = self::configuration(["S3-Users" => self::s3Destination("testS3Bucket-Users")], 1000, 5);
        $configuration->setConcurrentUploads(2);

        $json = JsonExtensions::getDefaultMapper()->normalize($configuration);

        $this->assertEquals(["Destinations", "CheckFrequencyInSec", "MaxItemsToProcess", "ConcurrentUploads", "Disabled"], array_keys($json));
        $this->assertEquals("testS3Bucket-Users", $json["Destinations"]["S3-Users"]["S3Settings"]["BucketName"]);
        $this->assertFalse($json["Destinations"]["S3-Users"]["Disabled"]);

        /** @var RemoteAttachmentsConfiguration $deserialized */
        $deserialized = JsonExtensions::getDefaultMapper()->deserialize(json_encode($json), RemoteAttachmentsConfiguration::class, 'json');
        $this->assertInstanceOf(RemoteAttachmentsDestinationConfigurationMap::class, $deserialized->getDestinations());
        $this->assertEquals("testS3Bucket-Users", $deserialized->getDestinations()["S3-Users"]->getS3Settings()->getBucketName());
        $this->assertNull($deserialized->getDestinations()["S3-Users"]->getAzureSettings());
        $this->assertEquals(1000, $deserialized->getCheckFrequencyInSec());
        $this->assertEquals(5, $deserialized->getMaxItemsToProcess());
        $this->assertEquals(2, $deserialized->getConcurrentUploads());
    }

    public function testGetRemoteAttachmentsConfigurationReturnsNullWhenNotConfigured(): void
    {
        $this->skipBeforeRemoteAttachments();

        $store = $this->getDocumentStore();
        try {
            $this->assertNull($store->maintenance()->send(new GetRemoteAttachmentsConfigurationOperation()));
        } finally {
            $store->close();
        }
    }

    public function testCanPutAndGetRemoteAttachmentsConfiguration(): void
    {
        $this->skipBeforeRemoteAttachments();
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore();
        try {
            $result = $store->maintenance()->send(new ConfigureRemoteAttachmentsOperation(
                self::configuration(["S3-uSeRs" => self::s3Destination("testS3Bucket-Users")], null, 1)
            ));
            $this->assertNotNull($result->getRaftCommandIndex());

            /** @var RemoteAttachmentsConfiguration $config */
            $config = $store->maintenance()->send(new GetRemoteAttachmentsConfigurationOperation());
            $this->assertCount(1, $config->getDestinations());
            $this->assertEquals("testS3Bucket-Users", $config->getDestinations()["S3-uSeRs"]->getS3Settings()->getBucketName());
            $this->assertFalse($config->getDestinations()["S3-uSeRs"]->isDisabled());
            $this->assertNull($config->getCheckFrequencyInSec());

            $updated = self::configuration(["S3-Orders" => self::s3Destination("testS3Bucket-Orders", true)], 10000);
            $updated->setDisabled(true);
            $store->maintenance()->send(new ConfigureRemoteAttachmentsOperation($updated));

            $config = $store->maintenance()->send(new GetRemoteAttachmentsConfigurationOperation());
            $this->assertCount(1, $config->getDestinations());
            $this->assertTrue($config->isDisabled());
            $this->assertEquals("testS3Bucket-Orders", $config->getDestinations()["S3-Orders"]->getS3Settings()->getBucketName());
            $this->assertTrue($config->getDestinations()["S3-Orders"]->isDisabled());
            $this->assertEquals(10000, $config->getCheckFrequencyInSec());
        } finally {
            $store->close();
        }
    }

    public function testPutAttachmentWithRemoteParameters(): void
    {
        $this->skipBeforeRemoteAttachments();

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $parameters = new StoreAttachmentParameters("report.pdf", "abc");
            $parameters->setRemoteParameters(new RemoteAttachmentParameters("S3-Users", new DateTime("2030-01-01 10:00:00", new DateTimeZone("Europe/Warsaw"))));

            $details = $store->operations()->send(new PutAttachmentOperation("users/1", $parameters));
            $this->assertEquals("S3-Users", $details->getRemoteParameters()->getIdentifier());
            $this->assertEquals("2030-01-01T09:00:00+00:00", $details->getRemoteParameters()->getAt()->format(DATE_ATOM));

            $attachment = $store->operations()->send(new GetAttachmentOperation("users/1", "report.pdf", AttachmentType::document(), null));
            $this->assertEquals("abc", $attachment->getData());
            $remoteParameters = $attachment->getDetails()->getRemoteParameters();
            $this->assertEquals("S3-Users", $remoteParameters->getIdentifier());
            $this->assertEquals("2030-01-01T09:00:00+00:00", $remoteParameters->getAt()->format(DATE_ATOM));
            $this->assertTrue($remoteParameters->getFlags()->isNone());

            $session = $store->openSession();
            try {
                $user = $session->load(User::class, "users/1");
                $names = $session->advanced()->attachments()->getNames($user);
                $this->assertEquals("S3-Users", $names[0]->getRemoteParameters()->getIdentifier());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
