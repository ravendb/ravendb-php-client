<?php

namespace RavenDB\Constants;

class Headers
{
    public const REQUEST_TIME = "Request-Time";
    public const REFRESH_TOPOLOGY = "Refresh-Topology";
    public const TOPOLOGY_ETAG = "Topology-Etag";
    public const CLUSTER_TOPOLOGY_ETAG = "Cluster-Topology-Etag";
    public const LAST_KNOWN_CLUSTER_TRANSACTION_INDEX = "Known-Raft-Index";
    public const CLIENT_CONFIGURATION_ETAG = "Client-Configuration-Etag";
    public const REFRESH_CLIENT_CONFIGURATION = "Refresh-Client-Configuration";
    public const CLIENT_VERSION = "Raven-Client-Version";
    public const SERVER_VERSION = "Raven-Server-Version";
    public const ETAG = "ETag";
    public const IF_NONE_MATCH = "If-None-Match";
    public const TRANSFER_ENCODING = "Transfer-Encoding";
    public const CONTENT_ENCODING = "Content-Encoding";
    public const CONTENT_LENGTH = "Content-Length";
    public const DATABASE_MISSING = "Database-Missing";
    public const INCREMENTAL_TIME_SERIES_PREFIX = "INC:";
    public const X_FORWARDED_FOR = "X-Forwarded-For";
    public const SERVER_STARTUP_TIME = "Server-Startup-Time";
    public const DATABASE_CLUSTER_TRANSACTION_ID = "Database-Cluster-Tx-Id";
    public const STUDIO_VERSION = "Raven-Studio-Version";
    public const IF_MATCH = "If-Match";
    public const ACCEPT_ENCODING = "Accept-Encoding";
    public const CONTENT_DISPOSITION = "Content-Disposition";
    public const CONTENT_TYPE = "Content-Type";
    public const ORIGIN = "Origin";
    public const ATTACHMENT_HASH = "Attachment-Hash";
    public const ATTACHMENT_SIZE = "Attachment-Size";
    public const ATTACHMENT_REMOTE_PARAMETERS_AT = "Attachment-RemoteParameters-At";
    public const ATTACHMENT_REMOTE_PARAMETERS_FLAGS = "Attachment-RemoteParameters-Flags";
    public const ATTACHMENT_REMOTE_PARAMETERS_IDENTIFIER = "Attachment-RemoteParameters-Identifier";
}
