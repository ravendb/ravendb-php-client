<?php

namespace RavenDB\Documents\Operations\AI;

class EmbeddedSettings extends AbstractAiSettings
{
    public function compare(?AbstractAiSettings $other): int
    {
        return $other instanceof EmbeddedSettings ? AiSettingsCompareDifferences::NONE : AiSettingsCompareDifferences::ALL;
    }
}
