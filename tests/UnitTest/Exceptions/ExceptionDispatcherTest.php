<?php

namespace tests\RavenDB\UnitTest\Exceptions;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RavenDB\Constants\HttpStatusCode;
use RavenDB\Exceptions\BadResponseException;
use RavenDB\Exceptions\Commercial\LicenseLimitException;
use RavenDB\Exceptions\Commercial\LimitType;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\Database\BackupAlreadyRunningException;
use RavenDB\Exceptions\Documents\Compilation\IndexCompilationException;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\LegacyReplicationViolationException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Http\HttpResponse;
use Throwable;

class ExceptionDispatcherTest extends TestCase
{
    public static function serverTypes(): array
    {
        $names = [
            'BadRequestException',
            'CompareExchangeInvalidKeyException',
            'ReplicationHubNotFoundException',
            'Changes.ChangeProcessingException',
            'Cluster.CommandExecutionException',
            'Cluster.NodeIsPassiveException',
            'Commercial.LicenseActivationException',
            'Commercial.LicenseLimitException',
            'Commercial.PortInUseException',
            'Corax.NotImplementedInCoraxException',
            'Corax.NotSupportedInCoraxException',
            'Database.BackupAlreadyRunningException',
            'Database.DatabaseConcurrentLoadTimeoutException',
            'Database.DatabaseDisabledException',
            'Database.DatabaseIdleException',
            'Database.DatabaseLoadFailureException',
            'Database.DatabaseLoadTimeoutException',
            'Database.DatabaseNotRelevantException',
            'Database.DatabaseRestoringException',
            'Database.DatabaseSchemaErrorException',
            'Documents.DocumentCollectionMismatchException',
            'Documents.Analyzers.AnalyzerDoesNotExistException',
            'Documents.Attachments.AttachmentDoesNotExistException',
            'Documents.Attachments.InvalidAttachmentRangeException',
            'Documents.BulkInsert.BulkInsertAbortedException',
            'Documents.BulkInsert.BulkInsertClientException',
            'Documents.BulkInsert.BulkInsertInvalidOperationException',
            'Documents.BulkInsert.BulkInsertProtocolViolationException',
            'Documents.Compilation.AnalyzerCompilationException',
            'Documents.Compilation.SorterCompilationException',
            'Documents.Counters.CounterOverflowException',
            'Documents.Indexes.IndexAlreadyExistException',
            'Documents.Indexes.IndexCreationException',
            'Documents.Indexes.IndexDeletionException',
            'Documents.Indexes.IndexInvalidException',
            'Documents.Indexes.PendingRollingIndexException',
            'Documents.Patching.JavaScriptParseException',
            'Documents.Revisions.RevisionsDisabledException',
            'Documents.Session.NonUniqueObjectException',
            'Documents.Subscriptions.DocumentUnderActiveMigrationException',
            'Documents.Subscriptions.SubscriberErrorException',
            'Documents.Subscriptions.SubscriptionChangeVectorUpdateConcurrencyException',
            'Documents.Subscriptions.SubscriptionClosedException',
            'Documents.Subscriptions.SubscriptionConnectionDownException',
            'Documents.Subscriptions.SubscriptionCreationException',
            'Documents.Subscriptions.SubscriptionDoesNotBelongToNodeException',
            'Documents.Subscriptions.SubscriptionDoesNotExistException',
            'Documents.Subscriptions.SubscriptionException',
            'Documents.Subscriptions.SubscriptionInUseException',
            'Documents.Subscriptions.SubscriptionInvalidStateException',
            'Documents.Subscriptions.SubscriptionMessageTypeException',
            'Documents.Subscriptions.SubscriptionNameException',
            'Routing.RouteNotFoundException',
            'SchemaValidation.SchemaValidationException',
            'Security.AuthenticationException',
            'Security.CertificateNameMismatchException',
            'Security.InsufficientTransportLayerProtectionException',
            'Server.ServerLoadFailureException',
            'Sharding.ExecutionForShardException',
            'Sharding.NotSupportedInShardingException',
            'Sharding.ShardedBatchBehaviorViolationException',
            'Sharding.ShardedPatchBehaviorViolationException',
            'Sharding.ShardMismatchException',
        ];

        $cases = [];
        foreach ($names as $name) {
            $cases[$name] = ['Raven.Client.Exceptions.' . $name, 'RavenDB\\Exceptions\\' . str_replace('.', '\\', $name)];
        }
        return $cases;
    }

    #[DataProvider('serverTypes')]
    public function testDispatchesServerErrorTypeToMatchingException(string $serverType, string $expectedClass): void
    {
        $exception = self::dispatch(['Type' => $serverType], HttpStatusCode::INTERNAL_SERVER_ERROR);

        $this->assertSame($expectedClass, get_class($exception));
        $this->assertSame('error text', $exception->getMessage());
    }

    public function testWrapsServerErrorTypeThatIsNotRavenException(): void
    {
        $exception = self::dispatch(['Type' => 'Raven.Client.Exceptions.LegacyReplicationViolationException'], HttpStatusCode::INTERNAL_SERVER_ERROR);

        $this->assertSame(RavenException::class, get_class($exception));
        $this->assertInstanceOf(LegacyReplicationViolationException::class, $exception->getPrevious());
    }

    public function testFillsServerProvidedFields(): void
    {
        $licenseLimit = self::dispatch(['Type' => 'Raven.Client.Exceptions.Commercial.LicenseLimitException', 'LimitType' => 'ServerWideCustomSorters'], HttpStatusCode::INTERNAL_SERVER_ERROR);
        $this->assertInstanceOf(LicenseLimitException::class, $licenseLimit);
        $this->assertSame(LimitType::ServerWideCustomSorters, $licenseLimit->getLimitType());

        $backup = self::dispatch(['Type' => 'Raven.Client.Exceptions.Database.BackupAlreadyRunningException', 'OperationId' => 42, 'NodeTag' => 'A'], HttpStatusCode::INTERNAL_SERVER_ERROR);
        $this->assertInstanceOf(BackupAlreadyRunningException::class, $backup);
        $this->assertSame(42, $backup->getOperationId());
        $this->assertSame('A', $backup->getNodeTag());

        $compilation = self::dispatch(['Type' => 'Raven.Client.Exceptions.Documents.Compilation.IndexCompilationException', 'IndexDefinitionProperty' => 'Maps', 'ProblematicText' => 'from x'], HttpStatusCode::INTERNAL_SERVER_ERROR);
        $this->assertInstanceOf(IndexCompilationException::class, $compilation);
        $this->assertSame('Maps', $compilation->getIndexDefinitionProperty());
        $this->assertSame('from x', $compilation->getProblematicText());
    }

    public function testConcurrencyExceptionChainsServerErrorAndToleratesMissingChangeVectors(): void
    {
        $exception = self::dispatch(['Type' => 'Raven.Client.Exceptions.ConcurrencyException'], HttpStatusCode::CONFLICT);

        $this->assertInstanceOf(ConcurrencyException::class, $exception);
        $this->assertSame('message text', $exception->getMessage());
        $this->assertSame('error text', $exception->getPrevious()->getMessage());
        $this->assertNull($exception->getExpectedChangeVector());
        $this->assertNull($exception->getActualChangeVector());
    }

    public function testThrowsBadResponseWhenSchemaPropertyIsMissing(): void
    {
        $exception = self::dispatch(['Type' => null], HttpStatusCode::INTERNAL_SERVER_ERROR);

        $this->assertInstanceOf(BadResponseException::class, $exception);
        $this->assertStringContainsString("property 'Type' is null", $exception->getMessage());
    }

    private static function dispatch(array $fields, int $statusCode): Throwable
    {
        $json = array_merge(['Url' => '/databases/db1/docs', 'Message' => 'message text', 'Error' => 'error text'], $fields);

        try {
            ExceptionDispatcher::throwException(new HttpResponse(json_encode($json), $statusCode, []));
        } catch (Throwable $exception) {
            return $exception;
        }

        self::fail('Expected an exception to be thrown');
    }
}
