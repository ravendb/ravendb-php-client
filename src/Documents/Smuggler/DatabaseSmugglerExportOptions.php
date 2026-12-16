<?php

namespace RavenDB\Documents\Smuggler;

class DatabaseSmugglerExportOptions extends DatabaseSmugglerOptions
{
    private ?ExportCompressionAlgorithm $compressionAlgorithm = null;

    public function getCompressionAlgorithm(): ?ExportCompressionAlgorithm
    {
        return $this->compressionAlgorithm;
    }

    public function setCompressionAlgorithm(?ExportCompressionAlgorithm $compressionAlgorithm): void
    {
        $this->compressionAlgorithm = $compressionAlgorithm;
    }

    public function toRequestBody(): array
    {
        $body = parent::toRequestBody();
        $body['CompressionAlgorithm'] = $this->compressionAlgorithm?->getValue();
        return $body;
    }
}
