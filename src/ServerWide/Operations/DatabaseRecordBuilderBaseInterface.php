<?php

namespace RavenDB\ServerWide\Operations;

use Closure;
use RavenDB\Documents\Indexes\Analysis\AnalyzerDefinition;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Configuration\ClientConfiguration;
use RavenDB\Documents\Operations\Expiration\ExpirationConfiguration;
use RavenDB\Documents\Operations\Refresh\RefreshConfiguration;
use RavenDB\Documents\Operations\Revisions\RevisionsConfiguration;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesConfiguration;
use RavenDB\Documents\Queries\Sorting\SorterDefinition;
use RavenDB\ServerWide\DatabaseLockMode;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\ServerWide\DocumentsCompressionConfiguration;

interface DatabaseRecordBuilderBaseInterface
{
    public function toDatabaseRecord(): DatabaseRecord;

    public function disabled(): DatabaseRecordBuilderBaseInterface;

    public function encrypted(): DatabaseRecordBuilderBaseInterface;

    public function withLockMode(DatabaseLockMode $lockMode): DatabaseRecordBuilderBaseInterface;

    public function configureDocumentsCompression(DocumentsCompressionConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function withSorters(SorterDefinition ...$sorterDefinitions): DatabaseRecordBuilderBaseInterface;

    public function withAnalyzers(AnalyzerDefinition ...$analyzerDefinitions): DatabaseRecordBuilderBaseInterface;

    public function withIndexes(IndexDefinition ...$indexDefinitions): DatabaseRecordBuilderBaseInterface;

    public function withSettings(array $settings): DatabaseRecordBuilderBaseInterface;

    public function configureRevisions(RevisionsConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function configureRevisionsBin(object|array $configuration): DatabaseRecordBuilderBaseInterface;

    public function withEtls(Closure $builder): DatabaseRecordBuilderBaseInterface;

    public function withBackups(Closure $builder): DatabaseRecordBuilderBaseInterface;

    public function withReplication(Closure $builder): DatabaseRecordBuilderBaseInterface;

    public function withConnectionStrings(Closure $builder): DatabaseRecordBuilderBaseInterface;

    public function configureClient(ClientConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function configureStudio(object|array $configuration): DatabaseRecordBuilderBaseInterface;

    public function configureRefresh(RefreshConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function configureExpiration(ExpirationConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function configureTimeSeries(TimeSeriesConfiguration $configuration): DatabaseRecordBuilderBaseInterface;

    public function withIntegrations(Closure $builder): DatabaseRecordBuilderBaseInterface;
}
