<?php

namespace tests\RavenDB\Test\Server\Documents\AI\Agents;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\AI\Agents\AiAgentConfiguration;
use RavenDB\Documents\Operations\AI\AiConnectionString;
use RavenDB\Documents\Operations\AI\AiModelType;
use RavenDB\Documents\Operations\AI\OpenAiSettings;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

abstract class AiAgentTestBase extends RemoteTestBase
{
    protected const CONNECTION_STRING_NAME = "openai-chat";
    protected const SYSTEM_PROMPT = "You are an AI agent of an online shop, helping customers answer queries about that topic only. When talking about orders or products, include the ids as well.";

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.1", "<")) {
            $this->markTestSkipped("AI agents require RavenDB 7.1 or later");
        }
    }

    protected function skipIfServerIsOlderThan72(string $feature): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $this->markTestSkipped($feature . " requires RavenDB 7.2 or later");
        }
    }

    public function getDocumentStore(?string $database = null, bool $secured = false, ?Duration $waitForIndexingTimeout = null): DocumentStoreInterface
    {
        return parent::getDocumentStore($database ?? "ai_agents", $secured, $waitForIndexingTimeout);
    }

    protected static function putChatConnectionString(DocumentStoreInterface $store): void
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName(self::CONNECTION_STRING_NAME);
        $connectionString->setIdentifier(self::CONNECTION_STRING_NAME);
        $connectionString->setModelType(AiModelType::chat());
        $connectionString->setOpenAiSettings(new OpenAiSettings("test-key", "https://api.openai.com/v1", "gpt-4o-mini"));

        $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
    }

    protected static function disabledAgent(string $name = "shopping assistant"): AiAgentConfiguration
    {
        $agent = new AiAgentConfiguration($name, self::CONNECTION_STRING_NAME, self::SYSTEM_PROMPT);
        // enabled agents need a licence, disabled ones can be stored without one
        $agent->setDisabled(true);
        return $agent;
    }

    protected static function outputSample(): array
    {
        return ["Answer" => "Answer to the user question", "Relevant" => true];
    }
}
