<?php

namespace RavenDB\ServerWide;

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
}
