<?php

namespace RavenDB\Documents\Changes;

class ChangesSupportedFeatures
{
    public function __construct(
        public readonly bool $topologyChange,
        public readonly bool $aggressiveCachingChange
    ) {
    }

    public static function fromJson(array $json): ChangesSupportedFeatures
    {
        return new ChangesSupportedFeatures(
            (bool)($json['TopologyChange'] ?? false),
            (bool)($json['AggressiveCachingChange'] ?? false)
        );
    }
}
