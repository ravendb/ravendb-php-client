<?php

namespace tests\RavenDB\Test\Server\Documents\AI\Embeddings;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\AI\AddEmbeddingsGenerationOperation;
use RavenDB\Documents\Operations\AI\AddEmbeddingsGenerationOperationResult;
use RavenDB\Documents\Operations\AI\AiConnectionString;
use RavenDB\Documents\Operations\AI\ChunkingMethod;
use RavenDB\Documents\Operations\AI\ChunkingOptions;
use RavenDB\Documents\Operations\AI\EmbeddedSettings;
use RavenDB\Documents\Operations\AI\EmbeddingPathConfiguration;
use RavenDB\Documents\Operations\AI\EmbeddingsGenerationConfiguration;
use RavenDB\Documents\Operations\AI\UpdateEmbeddingsGenerationOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringResult;
use RavenDB\Documents\Operations\Etl\UpdateEtlOperationResult;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\DeleteOngoingTaskOperation;
use RavenDB\Documents\Operations\OngoingTasks\EmbeddingsGeneration;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class TasksManagementTest extends RemoteTestBase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!TestRunGuard::isServerVersionGreaterOrEqualThan70()) {
            $this->markTestSkipped("Embeddings generation requires RavenDB 7.0 or later");
        }
    }

    public function testCanDeleteTask(): void
    {
        $store = $this->getDocumentStore();
        try {
            $configuration = $this->configuration([
                new EmbeddingPathConfiguration("PostContent", self::defaultChunkingOptions()),
                new EmbeddingPathConfiguration("Comments", self::defaultChunkingOptions()),
            ]);
            $this->putEmbeddedConnectionString($store, $configuration->getConnectionStringName());

            /** @var AddEmbeddingsGenerationOperationResult $addResult */
            $addResult = $store->maintenance()->send(new AddEmbeddingsGenerationOperation($configuration));
            $this->assertNotNull($addResult->getRaftCommandIndex());
            $this->assertNotNull($addResult->getTaskId());
            $this->assertEquals("ai-task-testing", $addResult->getIdentifier());

            $store->maintenance()->send(new DeleteOngoingTaskOperation($addResult->getTaskId(), OngoingTaskType::embeddingsGeneration()));

            $ongoingTask = $store->maintenance()->send(new GetOngoingTaskInfoOperation($addResult->getTaskId(), OngoingTaskType::embeddingsGeneration()));
            $this->assertNull($ongoingTask);
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateTask(): void
    {
        $store = $this->getDocumentStore();
        try {
            $configuration = $this->configuration([
                new EmbeddingPathConfiguration("PostContent", self::defaultChunkingOptions()),
                new EmbeddingPathConfiguration("Comments", self::defaultChunkingOptions()),
            ]);
            $this->putEmbeddedConnectionString($store, $configuration->getConnectionStringName());

            /** @var AddEmbeddingsGenerationOperationResult $addResult */
            $addResult = $store->maintenance()->send(new AddEmbeddingsGenerationOperation($configuration));
            $this->assertNotNull($addResult->getTaskId());

            $configuration->setDisabled(true);
            $configuration->setIdentifier($addResult->getIdentifier());

            /** @var UpdateEtlOperationResult $update */
            $update = $store->maintenance()->send(new UpdateEmbeddingsGenerationOperation($addResult->getTaskId(), $configuration));

            /** @var EmbeddingsGeneration $ongoingTask */
            $ongoingTask = $store->maintenance()->send(new GetOngoingTaskInfoOperation($update->getTaskId(), OngoingTaskType::embeddingsGeneration()));
            $this->assertInstanceOf(EmbeddingsGeneration::class, $ongoingTask);
            $this->assertTrue($ongoingTask->getTaskState()->isDisabled());
            $this->assertEquals($configuration->getConnectionStringName(), $ongoingTask->getConnectionStringName());

            $storedConfiguration = $ongoingTask->getConfiguration();
            $this->assertNotNull($storedConfiguration);
            $this->assertEquals($addResult->getIdentifier(), $storedConfiguration->getIdentifier());
            $this->assertEquals("Posts", $storedConfiguration->getCollection());
            $this->assertCount(2, $storedConfiguration->getEmbeddingsPathConfigurations());
            $this->assertTrue(EmbeddingPathConfiguration::areEqual(
                $configuration->getEmbeddingsPathConfigurations()[0],
                $storedConfiguration->getEmbeddingsPathConfigurations()[0]
            ));
            $this->assertEquals("90.00:00:00", $storedConfiguration->getEmbeddingsCacheExpiration()->toString());
            $this->assertEquals("embeddings-from-paths", $storedConfiguration->getTransforms()[0]->getName());
        } finally {
            $store->close();
        }
    }

    public function testEmbeddingsGenerationConfigurationWithoutChunkingOptionsShouldProvideMeaningfulError(): void
    {
        $store = $this->getDocumentStore();
        try {
            $configuration = $this->configuration([new EmbeddingPathConfiguration("PostContent")]);
            $this->putEmbeddedConnectionString($store, $configuration->getConnectionStringName());

            try {
                $store->maintenance()->send(new AddEmbeddingsGenerationOperation($configuration));
                $this->fail("Expected the server to reject a path without ChunkingOptions");
            } catch (RavenException $exception) {
                $this->assertStringContainsString("Path 'PostContent': ChunkingOptions must be provided", $exception->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    private static function defaultChunkingOptions(): ChunkingOptions
    {
        return new ChunkingOptions(ChunkingMethod::plainTextSplitLines(), 2048);
    }

    private function configuration(array $paths): EmbeddingsGenerationConfiguration
    {
        $configuration = new EmbeddingsGenerationConfiguration();
        $configuration->setName("ai-task-testing");
        $configuration->setConnectionStringName("ai-service-connection");
        $configuration->setEmbeddingsPathConfigurations($paths);
        $configuration->setCollection("Posts");
        $configuration->setChunkingOptionsForQuerying(self::defaultChunkingOptions());
        return $configuration;
    }

    private function putEmbeddedConnectionString(DocumentStoreInterface $store, string $name): void
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName($name);
        $connectionString->setEmbeddedSettings(new EmbeddedSettings());

        /** @var PutConnectionStringResult $result */
        $result = $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
        $this->assertNotNull($result->getRaftCommandIndex());
    }
}
