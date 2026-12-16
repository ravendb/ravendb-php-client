<?php

namespace tests\RavenDB\Test\Server;

use RavenDB\Documents\Commands\PutDocumentCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\GetOperationStateCommand;
use RavenDB\Documents\Operations\Operation;
use RavenDB\Documents\Operations\SchemaValidation\StartSchemaValidationOperation;
use RavenDB\Documents\Operations\SchemaValidation\StartSchemaValidationParameters;
use RavenDB\Documents\Operations\SchemaValidation\StartValidateSchemaOperationResult;
use RavenDB\Documents\Operations\SchemaValidation\ValidateSchemaResult;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class SchemaValidationOperationTest extends RemoteTestBase
{
    private const SCHEMA = '{"properties":{"Prop":{"maxLength":10}}}';

    protected function setUp(): void
    {
        parent::setUp();

        if (version_compare(TestRunGuard::getServerVersionAsString(), '7.2', '<')) {
            $this->markTestSkipped("Schema validation requires RavenDB 7.2 or later.");
        }
    }

    public function testValidateSchemaWhenDoneShouldAbleToFetchResult(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putTestObj($store, "invalidDocId", "0123456789a");
            $this->putTestObj($store, "validDocId", "01");

            $result = $this->validate($store, $this->parameters());

            $this->assertEquals(1, $result->getErrorCount());
            $this->assertEquals(2, $result->getValidatedCount());
            $this->assertCount(1, $result->getErrors());
            $this->assertStringContainsString(
                "The length of the value '0123456789a' at 'Prop' should not exceed 10, but its actual length is 11.",
                $result->getErrors()["invalidDocId"]
            );
        } finally {
            $store->close();
        }
    }

    public function testValidateSchemaOperationWhenSettingEtagOnNonShardedShouldStartFromTheEtag(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putTestObj($store, "user/1", "0123456789a");
            $this->putTestObj($store, "user/2", "0123456789ab");

            $parameters = $this->parameters();
            $parameters->setMaxDocumentsToValidate(1);
            $result1 = $this->validate($store, $parameters);

            $this->assertEquals(["user/1"], array_keys($result1->getErrors()));
            $this->assertStringStartsWith("The length of the value '0123456789a' at 'Prop' should not exceed 10, but its actual length is 11.", $result1->getErrors()["user/1"]);

            $parameters = $this->parameters();
            $parameters->setStartEtag($result1->getLastEtag() + 1);
            $result2 = $this->validate($store, $parameters);

            $this->assertEquals(["user/2"], array_keys($result2->getErrors()));
            $this->assertStringStartsWith("The length of the value '0123456789ab' at 'Prop' should not exceed 10, but its actual length is 12.", $result2->getErrors()["user/2"]);
        } finally {
            $store->close();
        }
    }

    private function parameters(): StartSchemaValidationParameters
    {
        $parameters = new StartSchemaValidationParameters();
        $parameters->setSchemaDefinition(self::SCHEMA);
        $parameters->setCollection("TestObjs");
        return $parameters;
    }

    private function validate(DocumentStoreInterface $store, StartSchemaValidationParameters $parameters): ValidateSchemaResult
    {
        /** @var StartValidateSchemaOperationResult $started */
        $started = $store->maintenance()->send(new StartSchemaValidationOperation($parameters));

        $requestExecutor = $store->getRequestExecutor();
        (new Operation($requestExecutor, $store->getConventions(), $started->getOperationId(), $started->getOperationNodeTag()))->waitForCompletion(60);

        $command = new GetOperationStateCommand($started->getOperationId(), $started->getOperationNodeTag());
        $requestExecutor->execute($command);

        return $store->getConventions()->getEntityMapper()->denormalize($command->getResult()->getRawResult(),ValidateSchemaResult::class);
    }

    private function putTestObj(DocumentStoreInterface $store, string $id, string $prop): void
    {
        $store->getRequestExecutor()->execute(new PutDocumentCommand($id, null, ["Prop" => $prop, "@metadata" => ["@collection" => "TestObjs"]]));
    }
}
