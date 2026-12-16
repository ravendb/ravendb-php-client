<?php

namespace RavenDB\Http;

use RavenDB\Documents\Conventions\DocumentConventions;
use Throwable;

class TopologyLocalCache
{
    public const DATABASE_EXTENSION = 'raven-database-topology';
    public const CLUSTER_EXTENSION = 'raven-cluster-topology';

    public static function getTopologyHash(array $initialUrls): string
    {
        return strtoupper(hash('xxh64', strtolower(implode(',', $initialUrls))));
    }

    public static function getPath(string $fileName, DocumentConventions $conventions): string
    {
        return $conventions->getTopologyCacheLocation() . DIRECTORY_SEPARATOR . $fileName;
    }

    public static function tryLoad(string $fileName, DocumentConventions $conventions): ?Topology
    {
        if ($conventions->isDisableTopologyCache()) {
            return null;
        }

        return self::read(self::getPath($fileName, $conventions));
    }

    public static function trySaving(string $fileName, ?Topology $topology, DocumentConventions $conventions): void
    {
        if ($conventions->isDisableTopologyCache()) {
            return;
        }

        $path = self::getPath($fileName, $conventions);

        try {
            if ($topology === null) {
                if (is_file($path)) {
                    unlink($path);
                }
                return;
            }

            $existing = self::read($path);
            if ($existing !== null && $existing->getEtag() >= $topology->getEtag()) {
                return;
            }

            $nodes = [];
            foreach ($topology->getNodes() ?? [] as $node) {
                $nodes[] = [
                    'Url' => $node->getUrl()->getValue(),
                    'ClusterTag' => $node->getClusterTag(),
                    'Database' => $node->getDatabase(),
                    'ServerRole' => $node->getServerRole()->getValue(),
                ];
            }

            file_put_contents($path, json_encode(['Nodes' => $nodes, 'Etag' => $topology->getEtag()]), LOCK_EX);
        } catch (Throwable) {
        }
    }

    private static function read(string $path): ?Topology
    {
        try {
            if (!is_file($path)) {
                return null;
            }

            $json = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

            $nodes = [];
            foreach ($json['Nodes'] as $nodeJson) {
                $node = new ServerNode();
                $node->setUrl($nodeJson['Url']);
                $node->setClusterTag($nodeJson['ClusterTag']);
                $node->setDatabase($nodeJson['Database']);
                $node->setServerRole(new ServerNodeRole($nodeJson['ServerRole']));
                $nodes[] = $node;
            }

            $topology = new Topology();
            $topology->setNodes($nodes);
            $topology->setEtag($json['Etag']);
            return $topology;
        } catch (Throwable) {
            return null;
        }
    }
}
