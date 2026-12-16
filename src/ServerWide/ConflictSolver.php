<?php

namespace RavenDB\ServerWide;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ConflictSolver
{
    #[SerializedName("ResolveByCollection")]
    private ?ScriptResolverArray $resolveByCollection = null;
    #[SerializedName("ResolveToLatest")]
    private bool $resolveToLatest = false;

    public function getResolveByCollection(): ?ScriptResolverArray
    {
        return $this->resolveByCollection;
    }

    public function setResolveByCollection(?ScriptResolverArray $resolveByCollection): void
    {
        $this->resolveByCollection = $resolveByCollection;
    }

    public function isResolveToLatest(): bool
    {
        return $this->resolveToLatest;
    }

    public function setResolveToLatest(bool $resolveToLatest): void
    {
        $this->resolveToLatest = $resolveToLatest;
    }

    public function conflictResolutionChanged(?ConflictSolver $other): bool
    {
        if ($other === null || $this->resolveToLatest !== $other->resolveToLatest) {
            return true;
        }

        $mine = $this->resolveByCollection;
        $theirs = $other->resolveByCollection;
        if ($mine === null || $theirs === null) {
            return $mine !== $theirs;
        }

        if (array_keys($mine->getArrayCopy()) !== array_keys($theirs->getArrayCopy())) {
            return true;
        }

        foreach ($mine as $collection => $resolver) {
            $otherResolver = $theirs[$collection];
            if (strcasecmp($resolver->getScript(), $otherResolver->getScript()) !== 0
                || $resolver->getLastModifiedTime() != $otherResolver->getLastModifiedTime()) {
                return true;
            }
        }

        return false;
    }

    #[Ignore]
    public function isEmpty(): bool
    {
        return $this->resolveByCollection !== null
            && count($this->resolveByCollection) === 0
            && !$this->resolveToLatest;
    }
}
