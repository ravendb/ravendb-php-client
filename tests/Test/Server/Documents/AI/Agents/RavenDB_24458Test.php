<?php

namespace tests\RavenDB\Test\Server\Documents\AI\Agents;

use RavenDB\Documents\Operations\AI\Agents\AddOrUpdateAiAgentOperation;
use RavenDB\Documents\Operations\AI\Agents\AiAgentConfiguration;
use RavenDB\Documents\Operations\AI\Agents\AiAgentParameter;
use RavenDB\Documents\Operations\AI\Agents\AiAgentToolQuery;
use RavenDB\Documents\Operations\AI\Agents\DeleteAiAgentOperation;
use RavenDB\Documents\Operations\AI\Agents\GetAiAgentsOperation;
use RavenDB\Documents\Operations\AI\Agents\GetAiAgentsResponse;
use RavenDB\Exceptions\RavenException;

class RavenDB_24458Test extends AiAgentTestBase
{
    public function testTwoConfigsWithSimilarIdentifierShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agents = self::getAgents();
            $agents[0]->setName("agent0 name");
            $agents[1]->setName("agent1 name");
            $agents[0]->setIdentifier("agent0-identifier");
            $agents[1]->setIdentifier($agents[0]->getIdentifier());

            $store->maintenance()->send(new AddOrUpdateAiAgentOperation($agents[0], self::outputSample()));

            try {
                $store->maintenance()->send(new AddOrUpdateAiAgentOperation($agents[1], self::outputSample()));
                $this->fail("Expected RavenException");
            } catch (RavenException $e) {
                $this->assertStringContainsString(
                    "Can't update AI Agent config: 'agent1 name'. The identifier 'agent0-identifier' is already used by AI Agent config 'agent0 name'",
                    $e->getMessage()
                );
            }

            $agents[1]->setIdentifier("agent1-identifier");
            $store->maintenance()->send(new AddOrUpdateAiAgentOperation($agents[1], self::outputSample()));
        } finally {
            $store->close();
        }
    }

    public function testUpdateConfig(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agents = self::getAgents();
            $result = $store->maintenance()->send(new AddOrUpdateAiAgentOperation($agents[0], self::outputSample()));
            $agents[0]->setIdentifier($result->getIdentifier());
            $this->assertOnlyAgent($store, $agents[0]);

            $agents[1]->setIdentifier($agents[0]->getIdentifier());
            $agents[1]->setName($agents[0]->getName());
            $store->maintenance()->send(new AddOrUpdateAiAgentOperation($agents[1], self::outputSample()));
            $this->assertOnlyAgent($store, $agents[1]);

            $this->assertNotNull($store->maintenance()->send(new DeleteAiAgentOperation($agents[0]->getIdentifier())));

            try {
                $store->maintenance()->send(new GetAiAgentsOperation($agents[0]->getIdentifier()));
                $this->fail("Expected RavenException");
            } catch (RavenException $e) {
                $this->assertStringContainsString("AI Agent 'shopping-assistant' doesn't exists", $e->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    private function assertOnlyAgent($store, AiAgentConfiguration $expected): void
    {
        /** @var GetAiAgentsResponse $response */
        $response = $store->maintenance()->send(new GetAiAgentsOperation());
        $this->assertCount(1, $response->getAiAgents());

        $this->assertEquals(self::withoutChatTrimming($store, $expected), self::withoutChatTrimming($store, $response->getAiAgents()[0]));
    }

    // the server fills in the default summarization prompts
    private static function withoutChatTrimming($store, AiAgentConfiguration $agent): array
    {
        $json = $store->getConventions()->getEntityMapper()->normalize($agent);
        unset($json['ChatTrimming']);
        return $json;
    }

    /**
     * @return AiAgentConfiguration[]
     */
    private static function getAgents(): array
    {
        $first = self::disabledAgent();
        $first->setQueries([
            self::query("ProductSearch", "semantic search the store product catalog", "from Products where vector.search(embedding.text(Name), \$query)", "{\"query\": [\"term or phrase to search in the catalog\"]}"),
            self::query("RecentOrder", "Get the recent orders of the current user", "from Orders where Company = \$company order by OrderedAt desc limit 10", "{}"),
        ]);
        $first->getParameters()->append(new AiAgentParameter("company"));

        $second = self::disabledAgent();
        $second->setQueries([
            self::query("ProductSearch", "semantic search the store product catalog", "from Products where vector.search(embedding.text(Name), \$query)", "{\"query\": [\"term or phrase to search in the catalog\"]}"),
        ]);

        return [$first, $second];
    }

    private static function query(string $name, string $description, string $query, string $parametersSampleObject): AiAgentToolQuery
    {
        $toolQuery = new AiAgentToolQuery($name, $description, $query);
        $toolQuery->setParametersSampleObject($parametersSampleObject);
        return $toolQuery;
    }
}
