<?php

namespace RavenDB\Documents\Changes;

class TopologyChange extends DatabaseChange
{
    private ?string $url = null;
    private ?string $database = null;

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getDatabase(): ?string
    {
        return $this->database;
    }

    public function setDatabase(?string $database): void
    {
        $this->database = $database;
    }

    public function toJson(): array
    {
        return [
            'Url' => $this->url,
            'Database' => $this->database,
        ];
    }

    public static function fromJson(array $value): TopologyChange
    {
        $change = new TopologyChange();
        $change->setUrl($value['Url'] ?? null);
        $change->setDatabase($value['Database'] ?? null);
        return $change;
    }
}
