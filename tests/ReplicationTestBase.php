<?php

namespace tests\RavenDB;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\Etl\RavenConnectionString;
use RavenDB\Documents\Operations\Replication\ExternalReplication;
use RavenDB\Documents\Operations\Replication\ExternalReplicationBase;
use RavenDB\Documents\Operations\Replication\PullReplicationAsSink;
use RavenDB\Documents\Operations\Replication\UpdateExternalReplicationOperation;
use RavenDB\Documents\Operations\Replication\UpdatePullReplicationAsSinkOperation;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\ServerWide\Operations\ModifyOngoingTaskResult;
use RavenDB\Utils\Stopwatch;

class ReplicationTestBase extends RemoteTestBase
{
//    protected void modifyReplicationDestination(ReplicationNode replicationNode) {
//        // empty by design
//    }
//
//    public static class Marker {
//        private String id;
//
//        public String getId() {
//            return id;
//        }
//
//        public void setId(String id) {
//            this.id = id;
//        }
//    }
//
//    protected void ensureReplicating(IDocumentStore src, IDocumentStore dst) {
//        String id = "marker/" + UUID.randomUUID();
//
//        try (IDocumentSession s = src.openSession()) {
//            s.store(new Marker(), id);
//            s.saveChanges();
//        }
//
//        assertThat(waitForDocumentToReplicate(dst, ObjectNode.class, id, 15_000))
//            .isNotNull();
//    }
//
    /**
     * @return ModifyOngoingTaskResult[]
     */
    protected function setupReplication(DocumentStoreInterface $fromStore, DocumentStoreInterface ...$destinations): array
    {
        $result = [];

        foreach ($destinations as $store) {
            $databaseWatcher = new ExternalReplication($store->getDatabase(), "ConnectionString-" . $store->getIdentifier());
            $result[] = $this->addWatcherToReplicationTopology($fromStore, $databaseWatcher);
        }

        return $result;
    }

    protected function addWatcherToReplicationTopology(DocumentStoreInterface $store, ExternalReplicationBase $watcher, string ...$urls): ModifyOngoingTaskResult
    {
        $connectionString = new RavenConnectionString();
        $connectionString->setName($watcher->getConnectionStringName());
        $connectionString->setDatabase($watcher->getDatabase());
        $connectionString->setTopologyDiscoveryUrls(count($urls) > 0 ? $urls : $store->getUrls());

        $store->maintenance()->send(new PutConnectionStringOperation($connectionString));

        $operation = match (true) {
            $watcher instanceof PullReplicationAsSink => new UpdatePullReplicationAsSinkOperation($watcher),
            $watcher instanceof ExternalReplication => new UpdateExternalReplicationOperation($watcher),
            default => throw new IllegalArgumentException("Unrecognized type: " . get_class($watcher)),
        };

        return $store->maintenance()->send($operation);
    }
//
//    protected static ModifyOngoingTaskResult deleteOngoingTask(DocumentStore store, long taskId, OngoingTaskType taskType) {
//        DeleteOngoingTaskOperation op = new DeleteOngoingTaskOperation(taskId, taskType);
//        return store.maintenance().send(op);
//    }

    protected function waitForDocumentToReplicate(DocumentStoreInterface $store, ?string $className, ?string $id, int $timeout): mixed
    {
        $sw = Stopwatch::createStarted();

        while ($sw->elapsedInMillis() <= $timeout) {
            $session = $store->openSession();
            try {
                $doc = $session->load($className, $id);
                if ($doc != null) {
                    return $doc;
                }
            } finally {
                $session->close();
            }

            usleep(500000);
        }

        return null;
    }

//    protected static int getPromotableCount(IDocumentStore store, String databaseName) {
//        DatabaseRecordWithEtag res = store.maintenance().server().send(new GetDatabaseRecordOperation(databaseName));
//        if (res == null) {
//            return -1;
//        }
//        return res.getTopology().getPromotables().size();
//    }
//
//    protected static int getRehabCount(IDocumentStore store, String databaseName) {
//        DatabaseRecordWithEtag res = store.maintenance().server().send(new GetDatabaseRecordOperation(databaseName));
//        if (res == null) {
//            return -1;
//        }
//        return res.getTopology().getRehabs().size();
//    }
//
//    protected static int getMembersCount(IDocumentStore store, String databaseName) {
//        DatabaseRecordWithEtag res = store.maintenance().server().send(new GetDatabaseRecordOperation(databaseName));
//        if (res == null) {
//            return -1;
//        }
//        return res.getTopology().getMembers().size();
//    }
//
//    protected static int getDeletionCount(IDocumentStore store, String databaseName) {
//        DatabaseRecordWithEtag res = store.maintenance().server().send(new GetDatabaseRecordOperation(databaseName));
//        if (res == null) {
//            return -1;
//        }
//        return res.getDeletionInProgress().size();
//    }
//
//    protected String getClientCertificateAsBase64() throws Exception {
//        KeyStore keyStore = getTestClientCertificate();
//
//        String alias = keyStore.aliases().nextElement();
//        Certificate certificate = keyStore.getCertificate(alias);
//        return org.apache.commons.codec.binary.Base64.encodeBase64String(certificate.getEncoded());
//    }
}
