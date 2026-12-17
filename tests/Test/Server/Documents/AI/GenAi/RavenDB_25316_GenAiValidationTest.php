<?php

namespace tests\RavenDB\Test\Server\Documents\AI\GenAi;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\AI\AddGenAiOperation;
use RavenDB\Documents\Operations\AI\AiConnectionString;
use RavenDB\Documents\Operations\AI\AiModelType;
use RavenDB\Documents\Operations\AI\GenAiConfiguration;
use RavenDB\Documents\Operations\AI\GenAiTransformation;
use RavenDB\Documents\Operations\AI\OpenAiSettings;
use RavenDB\Documents\Operations\AI\UpdateGenAiOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class RavenDB_25316_GenAiValidationTest extends RemoteTestBase
{
    private const JSON_SCHEMA = '{"name":"schema","strict":true,"schema":{"type":"object","properties":{"Answer":{"type":"string"}},"required":["Answer"],"additionalProperties":false}}';

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.1", "<")) {
            $this->markTestSkipped("GenAI tasks require RavenDB 7.1 or later");
        }
    }

    public function testAddGenAiShouldFailWhenPromptIsNullOrEmpty(): void
    {
        foreach ([null, ""] as $promptValue) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $config->setPrompt($promptValue);

                $this->assertInvalidConfiguration(fn() => $store->maintenance()->send(new AddGenAiOperation($config)));
            } finally {
                $store->close();
            }
        }
    }

    public function testUpdateGenAiShouldFailWhenPromptIsNullOrEmpty(): void
    {
        foreach ([null, ""] as $promptValue) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $store->maintenance()->send(new AddGenAiOperation($config));
                $taskId = $this->getTaskId($store, $config->getName());

                $config->setPrompt($promptValue);

                $this->assertInvalidConfiguration(fn() => $store->maintenance()->send(new UpdateGenAiOperation($taskId, $config)));
            } finally {
                $store->close();
            }
        }
    }

    public function testAddGenAiShouldSucceedWhenOnlySampleObjectIsProvided(): void
    {
        foreach ([null, ""] as $jsonSchema) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $config->setJsonSchema($jsonSchema);

                $store->maintenance()->send(new AddGenAiOperation($config));
                $this->assertGreaterThan(0, $this->getTaskId($store, $config->getName()));
            } finally {
                $store->close();
            }
        }
    }

    public function testAddGenAiShouldSucceedWhenOnlyJsonSchemaIsProvided(): void
    {
        foreach ([null, ""] as $sampleObject) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $config->setSampleObject($sampleObject);

                $store->maintenance()->send(new AddGenAiOperation($config));
                $this->assertGreaterThan(0, $this->getTaskId($store, $config->getName()));
            } finally {
                $store->close();
            }
        }
    }

    public function testUpdateGenAiShouldSucceedWhenOnlySampleObjectIsProvided(): void
    {
        foreach ([null, ""] as $jsonSchema) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $store->maintenance()->send(new AddGenAiOperation($config));
                $taskId = $this->getTaskId($store, $config->getName());

                $config->setJsonSchema($jsonSchema);
                $store->maintenance()->send(new UpdateGenAiOperation($taskId, $config));
                $this->assertGreaterThan(0, $this->getTaskId($store, $config->getName()));
            } finally {
                $store->close();
            }
        }
    }

    public function testUpdateGenAiShouldSucceedWhenOnlyJsonSchemaIsProvided(): void
    {
        foreach ([null, ""] as $sampleObject) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $store->maintenance()->send(new AddGenAiOperation($config));
                $taskId = $this->getTaskId($store, $config->getName());

                $config->setSampleObject($sampleObject);
                $store->maintenance()->send(new UpdateGenAiOperation($taskId, $config));
                $this->assertGreaterThan(0, $this->getTaskId($store, $config->getName()));
            } finally {
                $store->close();
            }
        }
    }

    public function testUpdateGenAiShouldFailWhenBothSampleObjectAndJsonSchemaAreNull(): void
    {
        foreach ([null, ""] as $emptyOrNull) {
            $store = $this->getDocumentStore();
            try {
                $config = $this->seedMinimalValidConfig($store);
                $store->maintenance()->send(new AddGenAiOperation($config));
                $taskId = $this->getTaskId($store, $config->getName());

                $config->setJsonSchema($emptyOrNull);
                $config->setSampleObject($emptyOrNull);

                $this->assertInvalidConfiguration(fn() => $store->maintenance()->send(new UpdateGenAiOperation($taskId, $config)));
            } finally {
                $store->close();
            }
        }
    }

    private function assertInvalidConfiguration(callable $action): void
    {
        try {
            $action();
            $this->fail("Expected the server to reject the GenAI configuration");
        } catch (RavenException $exception) {
            $this->assertStringContainsString("Invalid ETL configuration", $exception->getMessage());
            $this->assertStringContainsString("Prompt", $exception->getMessage());
        }
    }

    private function getTaskId(DocumentStoreInterface $store, string $name): int
    {
        return $store->maintenance()->send(new GetOngoingTaskInfoOperation($name, OngoingTaskType::genAi()))->getTaskId();
    }

    private function seedMinimalValidConfig(DocumentStoreInterface $store): GenAiConfiguration
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName("open-ai-chat");
        $connectionString->setIdentifier("open-ai-chat");
        $connectionString->setModelType(AiModelType::chat());
        $connectionString->setOpenAiSettings(new OpenAiSettings("test-key", "https://api.openai.com/v1", "gpt-4o-mini"));
        $store->maintenance()->send(new PutConnectionStringOperation($connectionString));

        $config = new GenAiConfiguration();
        $config->setName("GenAi-Validation");
        $config->setIdentifier("genai-validation");
        $config->setConnectionStringName($connectionString->getName());
        $config->setCollection("Docs");
        $config->setDisabled(true);
        $config->setPrompt("You are a helpful assistant.");
        $config->setGenAiTransformation(new GenAiTransformation("ai.genContext({ text: this.Body });"));
        $config->setUpdateScript("this.Answer = \$output.Answer;");
        $config->setSampleObject(json_encode(["Answer" => "text"]));
        $config->setJsonSchema(self::JSON_SCHEMA);
        return $config;
    }
}
