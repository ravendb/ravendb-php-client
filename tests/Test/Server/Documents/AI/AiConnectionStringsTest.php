<?php

namespace tests\RavenDB\Test\Server\Documents\AI;

use RavenDB\Documents\Operations\AI\AiConnectionString;
use RavenDB\Documents\Operations\AI\AiModelType;
use RavenDB\Documents\Operations\AI\AiSettingsCompareDifferences;
use RavenDB\Documents\Operations\AI\AiTaskIdentifierHelper;
use RavenDB\Documents\Operations\AI\AnthropicSettings;
use RavenDB\Documents\Operations\AI\AzureOpenAiSettings;
use RavenDB\Documents\Operations\AI\EmbeddedSettings;
use RavenDB\Documents\Operations\AI\GoogleAiVersion;
use RavenDB\Documents\Operations\AI\GoogleSettings;
use RavenDB\Documents\Operations\AI\HuggingFaceSettings;
use RavenDB\Documents\Operations\AI\MistralAiSettings;
use RavenDB\Documents\Operations\AI\OllamaSettings;
use RavenDB\Documents\Operations\AI\OpenAiSettings;
use RavenDB\Documents\Operations\AI\VertexSettings;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsOperation;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsResult;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\RavenException;
use RavenDB\ServerWide\ConnectionStringType;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class AiConnectionStringsTest extends RemoteTestBase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!TestRunGuard::isServerVersionGreaterOrEqualThan70()) {
            $this->markTestSkipped("AI connection strings require RavenDB 7.0 or later");
        }
    }

    public function testCanPutAiConnectionStringWithValidConfigurationShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            foreach ($this->connectionStringPerProvider() as $connectionString) {
                $store->maintenance()->send(new PutConnectionStringOperation($connectionString));

                /** @var GetConnectionStringsResult $result */
                $result = $store->maintenance()->send(new GetConnectionStringsOperation($connectionString->getName(), ConnectionStringType::ai()));
                $aiConnectionStrings = $result->getAiConnectionStrings();
                $this->assertNotNull($aiConnectionStrings);
                $this->assertCount(1, $aiConnectionStrings);

                /** @var AiConnectionString $stored */
                $stored = $aiConnectionStrings[$connectionString->getName()];
                $this->assertEquals($connectionString->getIdentifier(), $stored->getIdentifier());
                $this->assertEquals((string)$connectionString->getModelType(), (string)$stored->getModelType());
                $this->assertEquals((string)$connectionString->getActiveProvider(), (string)$stored->getActiveProvider());
                $this->assertNotNull($stored->getActiveProviderInstance());
                $this->assertEquals(AiSettingsCompareDifferences::NONE, $connectionString->getActiveProviderInstance()->compare($stored->getActiveProviderInstance()));
            }
        } finally {
            $store->close();
        }
    }

    public function testPutAiConnectionStringWithoutProviderSettingsShouldThrow(): void
    {
        $this->skipBeforeRavenDb72();

        $store = $this->getDocumentStore();
        try {
            $connectionString = new AiConnectionString();
            $connectionString->setName("no-provider");
            $connectionString->setIdentifier("no-provider");
            $connectionString->setModelType(AiModelType::chat());

            try {
                $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
                $this->fail("Expected the server to reject an AI connection string without provider settings");
            } catch (RavenException $exception) {
                $this->assertStringContainsString("At least one of the following settings must be set", $exception->getMessage());
            }

            $errors = [];
            $this->assertFalse($connectionString->validate($errors));
            foreach (["OpenAiSettings", "AzureOpenAiSettings", "OllamaSettings", "EmbeddedSettings", "GoogleSettings", "HuggingFaceSettings", "MistralAiSettings", "VertexSettings", "AnthropicSettings"] as $name) {
                $this->assertStringContainsString($name, $errors[0]);
            }
        } finally {
            $store->close();
        }
    }

    public function testPutConnectionStringRejectsNonPositiveEmbeddingsMaxConcurrentBatches(): void
    {
        $this->skipBeforeRavenDb72();

        $store = $this->getDocumentStore();
        try {
            foreach ([0, -1] as $embeddingsMaxConcurrentBatches) {
                $settings = new EmbeddedSettings();
                $settings->setEmbeddingsMaxConcurrentBatches($embeddingsMaxConcurrentBatches);

                $connectionString = new AiConnectionString();
                $connectionString->setName("invalid connection");
                $connectionString->setEmbeddedSettings($settings);
                $connectionString->setIdentifier($connectionString->generateIdentifier());

                try {
                    $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
                    $this->fail("Expected the server to reject EmbeddingsMaxConcurrentBatches " . $embeddingsMaxConcurrentBatches);
                } catch (RavenException $exception) {
                    $this->assertStringContainsString("Value of `EmbeddingsMaxConcurrentBatches` field must be a positive number.", $exception->getMessage());
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testAiConnectionStringRejectsMissingIdentifierWhenNameHasNoAsciiLettersOrDigits(): void
    {
        $this->skipBeforeRavenDb72();

        $store = $this->getDocumentStore();
        try {
            $name = "日本語";
            $expectedError = "Can't generate an identifier from name '" . $name . "' because it contains no ASCII letters or digits";

            try {
                $store->maintenance()->send(new PutConnectionStringOperation($this->embeddedConnectionString($name, null)));
                $this->fail("Expected the server to reject a name it cannot generate an identifier from");
            } catch (RavenException $exception) {
                $this->assertStringContainsString($expectedError, $exception->getMessage());
            }

            $store->maintenance()->send(new PutConnectionStringOperation($this->embeddedConnectionString("Database " . $name, null)));

            /** @var GetConnectionStringsResult $result */
            $result = $store->maintenance()->send(new GetConnectionStringsOperation("Database " . $name, ConnectionStringType::ai()));
            $this->assertEquals(
                AiTaskIdentifierHelper::generateIdentifier("Database " . $name),
                $result->getAiConnectionStrings()["Database " . $name]->getIdentifier()
            );
        } finally {
            $store->close();
        }
    }

    public function testIdentifierHelperMatchesServerRules(): void
    {
        $this->assertEquals("my-task-1", AiTaskIdentifierHelper::generateIdentifier("My Task 1"));
        $this->assertEquals("cafe-re-sume", AiTaskIdentifierHelper::generateIdentifier("Café Résumé"));
        $this->assertNull(AiTaskIdentifierHelper::generateIdentifier("  "));

        try {
            AiTaskIdentifierHelper::generateIdentifier("日本語");
            $this->fail("Expected an identifier generation failure");
        } catch (IllegalStateException $exception) {
            $this->assertStringContainsString("contains no ASCII letters or digits", $exception->getMessage());
        }

        $this->assertTrue(AiTaskIdentifierHelper::validateIdentifier("posts-spam-check-1", $errors));
        $this->assertEmpty($errors);

        $this->assertFalse(AiTaskIdentifierHelper::validateIdentifier("Bad--id_-", $errors));
        $this->assertEquals([
            "Identifier contains uppercase letters;",
            "Identifier contains invalid characters: 'B', '_'. Only lowercase letters (a-z), numbers (0-9) and hyphens (-) are allowed.",
            "Identifier contains consecutive hyphens;",
            "Identifier ends with a hyphen;",
        ], $errors);
    }

    private function skipBeforeRavenDb72(): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $this->markTestSkipped("Server-side AI connection string validation requires RavenDB 7.2");
        }
    }

    /** @return AiConnectionString[] */
    private function connectionStringPerProvider(): array
    {
        $connectionStrings = [];

        $openAi = $this->aiConnectionString("open-ai");
        $openAi->setOpenAiSettings(new OpenAiSettings("test-key", "https://api.openai.com/v1", "text-embedding-3-small", dimensions: 512));
        $connectionStrings[] = $openAi;

        $azure = $this->aiConnectionString("azure-open-ai");
        $azure->setAzureOpenAiSettings(new AzureOpenAiSettings("test-key", "https://test.openai.azure.com", "text-embedding-3-small", "deployment"));
        $connectionStrings[] = $azure;

        $ollama = $this->aiConnectionString("ollama");
        $ollama->setOllamaSettings(new OllamaSettings("http://localhost:11434", "nomic-embed-text"));
        $connectionStrings[] = $ollama;

        $connectionStrings[] = $this->embeddedConnectionString("embedded", "embedded");

        $google = $this->aiConnectionString("google");
        $google->setGoogleSettings(new GoogleSettings("text-embedding-004", "test-key", null, GoogleAiVersion::v1Beta()));
        $connectionStrings[] = $google;

        $huggingFace = $this->aiConnectionString("hugging-face");
        $huggingFace->setHuggingFaceSettings(new HuggingFaceSettings("test-key", "sentence-transformers/all-MiniLM-L6-v2"));
        $connectionStrings[] = $huggingFace;

        $mistral = $this->aiConnectionString("mistral-ai");
        $mistral->setMistralAiSettings(new MistralAiSettings("mistral-embed", "test-key", "https://api.mistral.ai/v1"));
        $connectionStrings[] = $mistral;

        $vertex = $this->aiConnectionString("vertex");
        $vertex->setVertexSettings(new VertexSettings("text-embedding-005", '{"type":"service_account","project_id":"test-project"}', "us-central1"));
        $connectionStrings[] = $vertex;

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", ">=")) {
            $anthropic = $this->aiConnectionString("anthropic");
            $anthropic->setModelType(AiModelType::chat());
            $anthropic->setAnthropicSettings(new AnthropicSettings("test-key", "claude-test-model", maxOutputTokens: 1024));
            $connectionStrings[] = $anthropic;
        }

        return $connectionStrings;
    }

    private function aiConnectionString(string $name): AiConnectionString
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName($name);
        $connectionString->setIdentifier($name);
        $connectionString->setModelType(AiModelType::textEmbeddings());
        return $connectionString;
    }

    private function embeddedConnectionString(string $name, ?string $identifier): AiConnectionString
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName($name);
        $connectionString->setIdentifier($identifier);
        $connectionString->setEmbeddedSettings(new EmbeddedSettings());
        return $connectionString;
    }
}
