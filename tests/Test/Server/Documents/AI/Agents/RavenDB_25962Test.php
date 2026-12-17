<?php

namespace tests\RavenDB\Test\Server\Documents\AI\Agents;

class RavenDB_25962Test extends AiAgentTestBase
{
    public function testCanDeleteAiAgent(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agent = self::disabledAgent("test-agent");
            $agent->setIdentifier("test-agent");

            $createResult = $store->ai()->createAgent($agent, self::outputSample());

            $this->assertNotNull($store->ai()->getAgent($createResult->getIdentifier()));

            $this->assertNotNull($store->ai()->deleteAgent($createResult->getIdentifier()));

            $this->assertCount(0, $store->ai()->getAgents()->getAiAgents());
        } finally {
            $store->close();
        }
    }
}
