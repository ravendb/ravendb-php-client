<?php

namespace RavenDB\Http;

use RavenDB\Exceptions\IllegalStateException;

enum HttpCompressionAlgorithm
{
    case Gzip;
    case Brotli;
    case Zstd;

    public function getContentEncoding(): string
    {
        return match ($this) {
            self::Gzip => 'gzip',
            self::Brotli => 'br',
            self::Zstd => 'zstd',
        };
    }

    public function compress(string $content): string
    {
        $compressed = match ($this) {
            self::Gzip => gzencode($content),
            self::Brotli => function_exists('brotli_compress') ? brotli_compress($content) : false,
            self::Zstd => function_exists('zstd_compress') ? zstd_compress($content) : false,
        };

        if ($compressed === false) {
            throw new IllegalStateException(
                'Cannot compress the request with ' . $this->name . ', the PHP extension for it is not loaded'
            );
        }

        return $compressed;
    }
}
