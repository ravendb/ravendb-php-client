<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GenAiTransformation
{
    #[SerializedName("Script")]
    private ?string $script = null;

    public function __construct(?string $script = null)
    {
        $this->script = $script;
    }

    public function validateScript(?string &$error = null): bool
    {
        $error = "";

        if (str_contains($this->script ?? '', "ai.genContext")) {
            return true;
        }

        $error = "You must call the ai.genContext(ctx) function in your script";
        return false;
    }

    public function getScript(): ?string
    {
        return $this->script;
    }

    public function setScript(?string $script): void
    {
        $this->script = $script;
    }
}
