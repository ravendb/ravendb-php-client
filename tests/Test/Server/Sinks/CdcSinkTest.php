<?php

namespace tests\RavenDB\Test\Server\Sinks;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\CdcSink\AddCdcSinkOperation;
use RavenDB\Documents\Operations\CdcSink\AddCdcSinkOperationResult;
use RavenDB\Documents\Operations\CdcSink\CdcColumnMapping;
use RavenDB\Documents\Operations\CdcSink\CdcColumnType;
use RavenDB\Documents\Operations\CdcSink\CdcSinkConfiguration;
use RavenDB\Documents\Operations\CdcSink\CdcSinkEmbeddedTableConfig;
use RavenDB\Documents\Operations\CdcSink\CdcSinkLinkedTableConfig;
use RavenDB\Documents\Operations\CdcSink\CdcSinkOnDeleteConfig;
use RavenDB\Documents\Operations\CdcSink\CdcSinkPostgresSettings;
use RavenDB\Documents\Operations\CdcSink\CdcSinkProcessState;
use RavenDB\Documents\Operations\CdcSink\CdcSinkRelationType;
use RavenDB\Documents\Operations\CdcSink\CdcSinkTableConfig;
use RavenDB\Documents\Operations\CdcSink\CdcSinkTaskState;
use RavenDB\Documents\Operations\CdcSink\Schema\CdcSinkSourceSchema;
use RavenDB\Documents\Operations\CdcSink\Schema\GetCdcSinkSchemaOperation;
use RavenDB\Documents\Operations\CdcSink\Test\CdcTestRequest;
use RavenDB\Documents\Operations\CdcSink\Test\CdcTestResult;
use RavenDB\Documents\Operations\CdcSink\Test\TestCdcSinkMappingOperation;
use RavenDB\Documents\Operations\CdcSink\Test\TestCdcSinkMappingRequest;
use RavenDB\Documents\Operations\CdcSink\Test\TestCdcSinkMappingResult;
use RavenDB\Documents\Operations\CdcSink\Test\TestCdcSinkOperation;
use RavenDB\Documents\Operations\CdcSink\Test\TestCdcSinkRowSelector;
use RavenDB\Documents\Operations\CdcSink\Test\VerifyCdcSinkOperation;
use RavenDB\Documents\Operations\CdcSink\UpdateCdcSinkOperation;
use RavenDB\Documents\Operations\CdcSink\UpdateCdcSinkOperationResult;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskCdcSink;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\RavenException;
use RavenDB\Extensions\JsonExtensions;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class CdcSinkTest extends RemoteTestBase
{
    public function testValidateRejectsLinkedJoinColumnNamingMappedProperty(): void
    {
        $configuration = $this->renamedJunctionConfig("CustomerId");

        $this->assertFalse($configuration->validate($errors, false, false));
        $this->assertCount(1, $errors);
        $this->assertStringContainsString("Linked table 'Customer' under 'CustomersAddressesMapping'", $errors[0]);
        $this->assertStringContainsString("join column 'CustomerId' is a mapped property name", $errors[0]);
        $this->assertStringContainsString("use 'Customer_Id' instead", $errors[0]);
    }

    public function testValidateAcceptsJoinColumnNamingSourceColumn(): void
    {
        $configuration = $this->renamedJunctionConfig("Customer_Id");

        $this->assertTrue($configuration->validate($errors, false, false), implode("; ", $errors));
    }

    public function testValidateAcceptsJoinColumnThatIsNotMapped(): void
    {
        $configuration = $this->renamedJunctionConfig("Customer_Id");
        $configuration->getTables()[0]->getLinkedTables()[1]->setJoinColumns(["Unmapped_Address_Id"]);

        $this->assertTrue($configuration->validate($errors, false, false), implode("; ", $errors));
    }

    public function testValidateRejectsEmbeddedJoinColumnNamingMappedProperty(): void
    {
        $embedded = new CdcSinkEmbeddedTableConfig();
        $embedded->setSourceTableSchema("public");
        $embedded->setSourceTableName("OrderItem");
        $embedded->setPropertyName("Items");
        $embedded->setType(CdcSinkRelationType::array());
        $embedded->setPrimaryKeyColumns(["Id"]);
        $embedded->setJoinColumns(["OrderId"]);
        $embedded->setColumns([self::column("Id", "Id"), self::column("Order_Id", "OrderId")]);

        $table = self::table("Orders", "Order", ["Id"], [self::column("Id", "Id")]);
        $table->setEmbeddedTables([$embedded]);

        $configuration = self::configuration([$table]);

        $this->assertFalse($configuration->validate($errors, false, false));
        $joinErrors = array_values(array_filter($errors, fn(string $error) => str_contains($error, "join column 'OrderId'")));
        $this->assertCount(1, $joinErrors);
        $this->assertStringContainsString("Embedded table 'OrderItem' under 'Orders'", $joinErrors[0]);
        $this->assertStringContainsString("use 'Order_Id' instead", $joinErrors[0]);
    }

    public function testValidateRejectsEmptyJoinColumn(): void
    {
        $configuration = $this->renamedJunctionConfig("  ");

        $this->assertFalse($configuration->validate($errors, false, false));
        $this->assertContains("Linked table 'Customer' under 'CustomersAddressesMapping': join column names cannot be empty", $errors);
    }

    public function testCollectAllTablesFlatEnumeratesRootAndEmbeddedTables(): void
    {
        $tables = $this->disabledTablesConfig(false)->collectAllTablesFlat("public");

        $this->assertEquals(
            ["public.orders", "public.order_lines", "public.products", "public.product_tags", "public.tag_details"],
            array_map(fn($table) => $table->getFullName(), $tables)
        );
    }

    public function testCollectAllTablesFlatExcludesDisabledRootTableAndItsEmbeddedTables(): void
    {
        $tables = $this->disabledTablesConfig(true)->collectAllTablesFlat("public");

        $this->assertEquals(["orders", "order_lines"], array_map(fn($table) => $table->getTableName(), $tables));
    }

    public function testConfigurationRoundTripsThroughServerJsonNames(): void
    {
        $configuration = $this->disabledTablesConfig(false);
        $configuration->setTaskId(3);
        $configuration->setSkipInitialLoad(true);
        $postgres = new CdcSinkPostgresSettings();
        $postgres->setPublicationName("pub");
        $postgres->setSlotName("slot");
        $configuration->setPostgres($postgres);
        $onDelete = new CdcSinkOnDeleteConfig();
        $onDelete->setIgnoreDeletes(true);
        $configuration->getTables()[0]->setOnDelete($onDelete);
        $configuration->getTables()[0]->getColumns()[0]->setType(CdcColumnType::json());
        $configuration->initialize(new SqlConnectionString());

        $mapper = JsonExtensions::getDefaultMapper();
        $json = $mapper->normalize($configuration);

        $this->assertEquals(["TaskId", "Disabled", "Name", "MentorNode", "PinToMentorNode", "ConnectionStringName", "Tables", "Postgres", "SkipInitialLoad"], array_keys($json));
        $this->assertEquals("Json", $json["Tables"][0]["Columns"][0]["Type"]);
        $this->assertEquals("Array", $json["Tables"][0]["EmbeddedTables"][0]["Type"]);
        $this->assertEquals("tag_id", $json["Tables"][1]["EmbeddedTables"][0]["EmbeddedTables"][0]["Columns"][0]["Column"]);

        /** @var CdcSinkConfiguration $restored */
        $restored = $mapper->denormalize($json, CdcSinkConfiguration::class);
        $this->assertEquals("slot", $restored->getPostgres()->getSlotName());
        $this->assertTrue($restored->getTables()[0]->getOnDelete()->isIgnoreDeletes());
        $this->assertTrue($restored->getTables()[0]->getColumns()[0]->getType()->isJson());
        $this->assertEquals("product_tags", $restored->getTables()[1]->getEmbeddedTables()[0]->getSourceTableName());
        $this->assertEquals("tag_details", $restored->getTables()[1]->getEmbeddedTables()[0]->getEmbeddedTables()[0]->getSourceTableName());
        $this->assertEquals(["order_id"], $restored->getTables()[0]->getEmbeddedTables()[0]->getJoinColumns());
    }

    public function testTaskStateAndProcessStateNames(): void
    {
        /** @var CdcSinkTaskState $state */
        $state = JsonExtensions::getDefaultMapper()->denormalize([
            "ConfigurationName" => "sink",
            "LastLsn" => "0/16B3748",
            "Tables" => ["public.orders" => ["InitialLoadCompleted" => true, "LastKeyValues" => ["5"], "KeyColumns" => ["id"]]],
        ], CdcSinkTaskState::class);

        $this->assertTrue($state->getTables()["public.orders"]->isInitialLoadCompleted());
        $this->assertEquals(["id"], $state->getTables()["public.orders"]->getKeyColumns());
        $this->assertEquals("@cdc-states/sink", CdcSinkTaskState::getDocumentId("sink"));
        $this->assertEquals("values/db/cdcsink/Sink", CdcSinkProcessState::generateItemName("db", "Sink"));
        $this->assertEquals("CDC Sink to TestSql", $this->renamedJunctionConfig("x")->getDefaultTaskName());
    }

    public function testSchemaTestAndDryRunReportMissingConnectionString(): void
    {
        if (!TestRunGuard::isServerVersionAtLeast(7, 2)) {
            $this->markTestSkipped("CDC sink requires RavenDB 7.2 or later");
        }

        $store = $this->getDocumentStore();
        try {
            /** @var CdcSinkSourceSchema $schema */
            $schema = $store->maintenance()->send(new GetCdcSinkSchemaOperation("missing", ["public"]));
            $this->assertFalse($schema->isSuccess());
            $this->assertStringContainsString("'missing' was not found", $schema->getErrors()[0]);
            $this->assertCount(0, $schema->getTables());

            $configuration = $this->renamedJunctionConfig("Customer_Id");
            $configuration->setConnectionStringName("missing");

            $mappingRequest = new TestCdcSinkMappingRequest();
            $mappingRequest->setConfiguration($configuration);
            $mappingRequest->setSourceTableName("CustomerAddresses");
            $mappingRequest->setRowSelector(TestCdcSinkRowSelector::first());
            $mappingRequest->setOperation(TestCdcSinkOperation::upsert());

            /** @var TestCdcSinkMappingResult $mapping */
            $mapping = $store->maintenance()->send(new TestCdcSinkMappingOperation($mappingRequest));
            $this->assertCount(0, $mapping->getResults());
            $this->assertStringContainsString("'missing' was not found", $mapping->getErrors()[0]);

            $emptyConfiguration = self::configuration([]);
            $verifyRequest = new CdcTestRequest();
            $verifyRequest->setConfiguration($emptyConfiguration);

            /** @var CdcTestResult $verify */
            $verify = $store->maintenance()->send(new VerifyCdcSinkOperation($verifyRequest));
            $this->assertFalse($verify->isSuccess());
            $this->assertStringContainsString("'Tables' list cannot be empty.", $verify->getError());
        } finally {
            $store->close();
        }
    }

    public function testCanAddAndUpdateCdcSink(): void
    {
        if (!TestRunGuard::isServerVersionAtLeast(7, 2)) {
            $this->markTestSkipped("CDC sink requires RavenDB 7.2 or later");
        }

        $store = $this->getDocumentStore();
        try {
            $this->putSqlConnectionString($store);

            $configuration = $this->renamedJunctionConfig("Customer_Id");
            $configuration->setDisabled(true);

            try {
                /** @var AddCdcSinkOperationResult $result */
                $result = $store->maintenance()->send(new AddCdcSinkOperation($configuration));
            } catch (RavenException $exception) {
                $this->assertStringContainsString("license doesn't support using the CDC sink feature", $exception->getMessage());
                return;
            }

            $this->assertGreaterThan(0, $result->getTaskId());

            $configuration->setName("Renamed");
            /** @var UpdateCdcSinkOperationResult $updateResult */
            $updateResult = $store->maintenance()->send(new UpdateCdcSinkOperation($result->getTaskId(), $configuration));

            /** @var OngoingTaskCdcSink $taskInfo */
            $taskInfo = $store->maintenance()->send(new GetOngoingTaskInfoOperation($updateResult->getTaskId(), OngoingTaskType::cdcSink()));
            $this->assertEquals("Renamed", $taskInfo->getTaskName());
            $this->assertEquals("TestSql", $taskInfo->getConnectionStringName());
            $this->assertEquals("Renamed", $taskInfo->getConfiguration()->getName());
        } finally {
            $store->close();
        }
    }

    private function putSqlConnectionString(DocumentStoreInterface $store): void
    {
        $connectionString = new SqlConnectionString();
        $connectionString->setName("TestSql");
        $connectionString->setFactoryName("Npgsql");
        $connectionString->setConnectionString("Host=localhost;Port=1;Database=cdc;Username=u;Password=p");
        $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
    }

    private function renamedJunctionConfig(string $customerJoinColumn): CdcSinkConfiguration
    {
        $table = self::table(
            "CustomersAddressesMapping",
            "CustomerAddresses",
            ["Customer_Id", "Address_Id"],
            [self::column("Customer_Id", "CustomerId"), self::column("Address_Id", "AddressId")]
        );
        $table->setLinkedTables([
            self::linked("Customer", "Customer", [$customerJoinColumn], "Customers"),
            self::linked("Address", "Address", ["Address_Id"], "Addresses"),
        ]);

        return self::configuration([$table]);
    }

    private function disabledTablesConfig(bool $productsDisabled): CdcSinkConfiguration
    {
        $orders = self::table("Orders", "orders", ["order_id"], [self::column("order_id", "OrderId"), self::column("customer_name", "CustomerName")]);
        $orders->setEmbeddedTables([self::embedded("order_lines", "Lines", "line_id", ["order_id"])]);

        $tagDetails = self::embedded("tag_details", "Details", "detail_id", ["tag_id"]);
        $tagDetails->setColumns([self::column("tag_id", "TagId")]);
        $tags = self::embedded("product_tags", "Tags", "tag_id", ["product_id"]);
        $tags->setEmbeddedTables([$tagDetails]);

        $products = self::table("Products", "products", ["product_id"], [self::column("product_id", "ProductId")]);
        $products->setDisabled($productsDisabled);
        $products->setEmbeddedTables([$tags]);

        return self::configuration([$orders, $products]);
    }

    private static function configuration(array $tables): CdcSinkConfiguration
    {
        $configuration = new CdcSinkConfiguration();
        $configuration->setName("TestCdc");
        $configuration->setConnectionStringName("TestSql");
        $configuration->setTables($tables);

        return $configuration;
    }

    private static function table(string $collection, string $sourceTable, array $primaryKeyColumns, array $columns): CdcSinkTableConfig
    {
        $table = new CdcSinkTableConfig();
        $table->setCollectionName($collection);
        $table->setSourceTableSchema("public");
        $table->setSourceTableName($sourceTable);
        $table->setPrimaryKeyColumns($primaryKeyColumns);
        $table->setColumns($columns);

        return $table;
    }

    private static function embedded(string $sourceTable, string $property, string $key, array $joinColumns): CdcSinkEmbeddedTableConfig
    {
        $embedded = new CdcSinkEmbeddedTableConfig();
        $embedded->setSourceTableSchema("public");
        $embedded->setSourceTableName($sourceTable);
        $embedded->setPropertyName($property);
        $embedded->setColumns([self::column($key, ucfirst($key))]);
        $embedded->setPrimaryKeyColumns([$key]);
        $embedded->setJoinColumns($joinColumns);
        $embedded->setType(CdcSinkRelationType::array());

        return $embedded;
    }

    private static function linked(string $sourceTable, string $property, array $joinColumns, string $collection): CdcSinkLinkedTableConfig
    {
        $linked = new CdcSinkLinkedTableConfig();
        $linked->setSourceTableSchema("public");
        $linked->setSourceTableName($sourceTable);
        $linked->setPropertyName($property);
        $linked->setJoinColumns($joinColumns);
        $linked->setLinkedCollectionName($collection);

        return $linked;
    }

    private static function column(string $column, string $name): CdcColumnMapping
    {
        $mapping = new CdcColumnMapping();
        $mapping->setColumn($column);
        $mapping->setName($name);

        return $mapping;
    }
}
