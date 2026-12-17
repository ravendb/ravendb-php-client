<?php

namespace tests\RavenDB\Test\Server\Documents\AI\Agents;

use RavenDB\Documents\Operations\AI\Agents\AiAgentParameter;
use RavenDB\Documents\Operations\AI\Agents\AiAgentToolAction;
use RavenDB\Documents\Operations\AI\Agents\AiAgentToolQuery;
use RavenDB\Exceptions\RavenException;

class AiAgentConfigurationValidationTest extends AiAgentTestBase
{
    public function testThrowOnMissingAgentParameter(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agent = self::disabledAgent();
            $agent->setQueries([
                self::query("ProductSearch", "semantic search the store product catalog", "from Products where vector.search(embedding.text(Name), \$query)", "{\"query\": [\"term or phrase to search in the catalog\"]}"),
                self::query("RecentOrder", "Get the recent orders of the current user", "from Orders where Company = \$company order by OrderedAt desc limit 10", "{}"),
            ]);

            $this->expectException(RavenException::class);
            $this->expectExceptionMessage("Tool query 'RecentOrder' contains parameters that are not defined in the agent configuration: 'company'");
            $store->ai()->createAgent($agent, self::outputSample());
        } finally {
            $store->close();
        }
    }

    public function testThrowOnDuplicateAgentParameter(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agent = self::disabledAgent();
            $agent->getParameters()->append(new AiAgentParameter("company", "good company"));
            $agent->getParameters()->append(new AiAgentParameter("company"));

            $this->expectException(RavenException::class);
            $this->expectExceptionMessage("Duplicate parameter names found in agent configuration: company");
            $store->ai()->createAgent($agent, self::outputSample());
        } finally {
            $store->close();
        }
    }

    public function testThrowOnDuplicateToolParameterUsage(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agent = self::disabledAgent();
            $agent->getParameters()->append(new AiAgentParameter("company"));
            $agent->setQueries([
                self::query("ProductSearch", "semantic search the store product catalog", "from Products where vector.search(embedding.text(Name), \$company)", "{\"company\": [\"term or phrase to search in the catalog\"]}"),
                self::query("RecentOrder", "Get the recent orders of the current user", "from Orders where Company = \$company order by OrderedAt desc limit 10", "{}"),
            ]);

            $this->expectException(RavenException::class);
            $this->expectExceptionMessage("Parameter company is defined on both the agent level and the query level for ProductSearch");
            $store->ai()->createAgent($agent, self::outputSample());
        } finally {
            $store->close();
        }
    }

    public function testThrowDuplicateToolName(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::putChatConnectionString($store);

            $agent = self::disabledAgent();
            $agent->getParameters()->append(new AiAgentParameter("company"));
            $agent->setQueries([
                self::query("ProductSearch", "semantic search the store product catalog", "from Products where vector.search(embedding.text(Name), \$query)", "{\"query\": [\"term or phrase to search in the catalog\"]}"),
            ]);
            $agent->setActions([new AiAgentToolAction("ProductSearch", "semantic search the store product catalog")]);

            $this->expectException(RavenException::class);
            $this->expectExceptionMessage("Tool action name 'ProductSearch' is not unique");
            $store->ai()->createAgent($agent, self::outputSample());
        } finally {
            $store->close();
        }
    }

    private static function query(string $name, string $description, string $query, string $parametersSampleObject): AiAgentToolQuery
    {
        $toolQuery = new AiAgentToolQuery($name, $description, $query);
        $toolQuery->setParametersSampleObject($parametersSampleObject);
        return $toolQuery;
    }
}
