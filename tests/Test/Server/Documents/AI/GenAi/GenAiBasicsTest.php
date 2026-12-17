<?php

namespace tests\RavenDB\Test\Server\Documents\AI\GenAi;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\AI\AddGenAiOperation;
use RavenDB\Documents\Operations\AI\AddGenAiOperationResult;
use RavenDB\Documents\Operations\AI\AiConnectionString;
use RavenDB\Documents\Operations\AI\AiModelType;
use RavenDB\Documents\Operations\AI\AiTaskIdentifierHelper;
use RavenDB\Documents\Operations\AI\GenAiConfiguration;
use RavenDB\Documents\Operations\AI\GenAiTransformation;
use RavenDB\Documents\Operations\AI\OllamaSettings;
use RavenDB\Documents\Operations\AI\UpdateGenAiOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\Etl\UpdateEtlOperationResult;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\DeleteOngoingTaskOperation;
use RavenDB\Documents\Operations\OngoingTasks\GenAi;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Documents\Operations\OngoingTasks\ToggleOngoingTaskStateOperation;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class GenAiBasicsTest extends RemoteTestBase
{
    private const UPDATE_SCRIPT = "const idx = this.Comments.findIndex(c => c.Id == \$input.Id);\nif (\$output.Blocked)\n{\n    this.Comments.splice(idx, 1);\n}";

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.1", "<")) {
            $this->markTestSkipped("GenAI tasks require RavenDB 7.1 or later");
        }
    }

    public function testCanCreateGenAiTask(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);

            /** @var AddGenAiOperationResult $result */
            $result = $store->maintenance()->send(new AddGenAiOperation($config));
            $this->assertNotNull($result->getTaskId());
            $this->assertEquals(AiTaskIdentifierHelper::generateIdentifier($config->getName()), $result->getIdentifier());
        } finally {
            $store->close();
        }
    }

    public function testCanEditGenAiTask(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);

            /** @var AddGenAiOperationResult $result */
            $result = $store->maintenance()->send(new AddGenAiOperation($config));

            $taskInfo = $this->getTaskInfo($store, $config->getName());
            $newUpdateScript = "const idx = this.Comments.findIndex(c => c.Id == \$input.Id);\nthis.Comments[idx].LegitComment = \$output.Blocked == false;\n";
            $config->setUpdateScript($newUpdateScript);
            $config->setIdentifier($result->getIdentifier());

            $store->maintenance()->send(new UpdateGenAiOperation($taskInfo->getTaskId(), $config));

            $taskInfo = $this->getTaskInfo($store, $config->getName());
            $this->assertInstanceOf(GenAi::class, $taskInfo);
            $this->assertEquals($newUpdateScript, $taskInfo->getConfiguration()->getUpdateScript());
            $this->assertEquals($config->getPrompt(), $taskInfo->getConfiguration()->getPrompt());
            $this->assertEquals($config->getSampleObject(), $taskInfo->getConfiguration()->getSampleObject());
            $this->assertEquals("Posts", $taskInfo->getConfiguration()->getCollection());
            $this->assertEquals($config->getGenAiTransformation()->getScript(), $taskInfo->getConfiguration()->getGenAiTransformation()->getScript());
            $this->assertEquals($config->getConnectionStringName(), $taskInfo->getConnectionStringName());
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteGenAiTask(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);
            $store->maintenance()->send(new AddGenAiOperation($config));

            $taskInfo = $this->getTaskInfo($store, $config->getName());
            $this->assertNotNull($taskInfo);

            $store->maintenance()->send(new DeleteOngoingTaskOperation($taskInfo->getTaskId(), OngoingTaskType::genAi()));

            $this->assertNull($this->getTaskInfo($store, $config->getName()));
        } finally {
            $store->close();
        }
    }

    public function testCanToggleGenAiTaskState(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);
            $config->setDisabled(false);
            $store->maintenance()->send(new AddGenAiOperation($config));

            $taskInfo = $this->getTaskInfo($store, $config->getName());
            $this->assertTrue($taskInfo->getTaskState()->isEnabled());
            $taskId = $taskInfo->getTaskId();

            $store->maintenance()->send(new ToggleOngoingTaskStateOperation($taskId, OngoingTaskType::genAi(), true));
            $this->assertTrue($this->getTaskInfo($store, $config->getName())->getTaskState()->isDisabled());

            $store->maintenance()->send(new ToggleOngoingTaskStateOperation($taskId, OngoingTaskType::genAi(), false));
            $this->assertTrue($this->getTaskInfo($store, $config->getName())->getTaskState()->isEnabled());
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowOnNonUniqueIdentifier(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);
            $store->maintenance()->send(new AddGenAiOperation($config));

            $identifier = $this->getTaskInfo($store, $config->getName())->getConfiguration()->getIdentifier();
            $this->assertNotEmpty($identifier);

            $config2 = new GenAiConfiguration();
            $config2->setName("PostsSpamCheck2");
            $config2->setConnectionStringName($config->getConnectionStringName());
            $config2->setPrompt($config->getPrompt());
            $config2->setCollection($config->getCollection());
            $config2->setSampleObject($config->getSampleObject());
            $config2->setUpdateScript($config->getUpdateScript());
            $config2->setGenAiTransformation($config->getGenAiTransformation());
            $config2->setIdentifier($identifier);
            $config2->setDisabled(true);

            try {
                $store->maintenance()->send(new AddGenAiOperation($config2));
                $this->fail("Expected the server to reject a duplicate identifier");
            } catch (RavenException $exception) {
                $this->assertStringContainsString("Can't create GenAI task", $exception->getMessage());
                $this->assertStringContainsString("The identifier '" . $identifier . "' is already used", $exception->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    public function testEnsureGenAiTaskHasUniqueName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);
            $store->maintenance()->send(new AddGenAiOperation($config));

            $this->expectException(RavenException::class);
            $store->maintenance()->send(new AddGenAiOperation($config));
        } finally {
            $store->close();
        }
    }

    public function testEnsureGenAiTaskHasUniqueName2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $config = $this->createConfiguration($store);
            $config->setIdentifier("posts-spam-check-1");

            /** @var AddGenAiOperationResult $r */
            $r = $store->maintenance()->send(new AddGenAiOperation($config));
            /** @var UpdateEtlOperationResult $r2 */
            $r2 = $store->maintenance()->send(new UpdateGenAiOperation($r->getTaskId(), $config));

            try {
                $store->maintenance()->send(new UpdateGenAiOperation($r->getTaskId(), $config));
                $this->fail("Expected the update of a replaced task id to fail");
            } catch (RavenException) {
            }

            /** @var UpdateEtlOperationResult $r3 */
            $r3 = $store->maintenance()->send(new UpdateGenAiOperation($r2->getTaskId(), $config));

            $this->assertEquals($r3->getTaskId(), $this->getTaskInfo($store, $config->getName())->getTaskId());
        } finally {
            $store->close();
        }
    }

    private function getTaskInfo(DocumentStoreInterface $store, string $name): ?GenAi
    {
        return $store->maintenance()->send(new GetOngoingTaskInfoOperation($name, OngoingTaskType::genAi()));
    }

    private function createConfiguration(DocumentStoreInterface $store): GenAiConfiguration
    {
        $connectionString = new AiConnectionString();
        $connectionString->setName("ollama-chat");
        $connectionString->setIdentifier("ollama-chat");
        $connectionString->setModelType(AiModelType::chat());
        $connectionString->setOllamaSettings(new OllamaSettings("http://localhost:11434", "llama3.2"));
        $store->maintenance()->send(new PutConnectionStringOperation($connectionString));

        $config = new GenAiConfiguration();
        $config->setName("PostsSpamCheck");
        $config->setConnectionStringName($connectionString->getName());
        $config->setPrompt("Check if the following blog post comment is spam or not");
        $config->setCollection("Posts");
        $config->setDisabled(true);
        $config->setSampleObject(json_encode(["Blocked" => true, "Reason" => "Concise reason for why this comment was marked as spam or ham"]));
        $config->setUpdateScript(self::UPDATE_SCRIPT);
        $config->setGenAiTransformation(new GenAiTransformation(
            "for(const comment of this.Comments)\n{\n    ai.genContext({Text: comment.Text, Author: comment.Author, Id: comment.Id});\n}"
        ));
        return $config;
    }
}
