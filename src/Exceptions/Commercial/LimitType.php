<?php

namespace RavenDB\Exceptions\Commercial;

enum LimitType: string
{
    case InvalidLicense = 'InvalidLicense';
    case ForbiddenHost = 'ForbiddenHost';
    case DynamicNodeDistribution = 'DynamicNodeDistribution';
    case ClusterSize = 'ClusterSize';
    case SnapshotBackup = 'SnapshotBackup';
    case CloudBackup = 'CloudBackup';
    case Encryption = 'Encryption';
    case DocumentsCompression = 'DocumentsCompression';
    case RollingIndexes = 'RollingIndexes';
    case ExternalReplication = 'ExternalReplication';
    case RavenEtl = 'RavenEtl';
    case SqlEtl = 'SqlEtl';
    case OlapEtl = 'OlapEtl';
    case ElasticSearchEtl = 'ElasticSearchEtl';
    case QueueEtl = 'QueueEtl';
    case SnowflakeEtl = 'SnowflakeEtl';
    case EmbeddingsGeneration = 'EmbeddingsGeneration';
    case GenAi = 'GenAi';
    case AiAgent = 'AiAgent';
    case AiAssistant = 'AiAssistant';
    case Quill = 'Quill';
    case Cores = 'Cores';
    case Snmp = 'Snmp';
    case PostgreSqlIntegration = 'PostgreSqlIntegration';
    case PowerBI = 'PowerBI';
    case DelayedExternalReplication = 'DelayedExternalReplication';
    case HighlyAvailableTasks = 'HighlyAvailableTasks';
    case PullReplicationAsHub = 'PullReplicationAsHub';
    case PullReplicationAsSink = 'PullReplicationAsSink';
    case TimeSeriesRollupsAndRetention = 'TimeSeriesRollupsAndRetention';
    case EncryptedBackup = 'EncryptedBackup';
    case AdditionalAssembliesFromNuGet = 'AdditionalAssembliesFromNuGet';
    case MonitoringEndpoints = 'MonitoringEndpoints';
    case ReadOnlyCertificates = 'ReadOnlyCertificates';
    case ConcurrentSubscriptions = 'ConcurrentSubscriptions';
    case TcpDataCompression = 'TcpDataCompression';
    case ServerWideBackups = 'ServerWideBackups';
    case ServerWideExternalReplications = 'ServerWideExternalReplications';
    case ServerWideCustomSorters = 'ServerWideCustomSorters';
    case ServerWideAnalyzers = 'ServerWideAnalyzers';
    case ServerWideConnectionStrings = 'ServerWideConnectionStrings';
    case IndexCleanup = 'IndexCleanup';
    case PeriodicBackup = 'PeriodicBackup';
    case ClientConfiguration = 'ClientConfiguration';
    case StudioConfiguration = 'StudioConfiguration';
    case QueueSink = 'QueueSink';
    case CdcSink = 'CdcSink';
    case DataArchival = 'DataArchival';
    case Sharding = 'Sharding';
    case Subscriptions = 'Subscriptions';
    case RevisionsConfiguration = 'RevisionsConfiguration';
    case Expiration = 'Expiration';
    case Refresh = 'Refresh';
    case Indexes = 'Indexes';
    case CustomSorters = 'CustomSorters';
    case CustomAnalyzers = 'CustomAnalyzers';
    case RemoteAttachments = 'RemoteAttachments';
    case SchemaValidation = 'SchemaValidation';
    case Sso = 'Sso';
}
