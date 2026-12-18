<?php

namespace RavenDB\Utils\WebSocket;

class WebSocketFrame
{
    public const OPCODE_CONTINUATION = 0x0;
    public const OPCODE_TEXT = 0x1;
    public const OPCODE_BINARY = 0x2;
    public const OPCODE_CLOSE = 0x8;
    public const OPCODE_PING = 0x9;
    public const OPCODE_PONG = 0xA;

    public function __construct(
        public readonly bool $fin,
        public readonly int $opcode,
        public readonly string $payload
    ) {
    }

    public function isControl(): bool
    {
        return ($this->opcode & 0x8) !== 0;
    }

    public static function encode(int $opcode, string $payload, bool $fin = true, ?string $mask = null): string
    {
        $mask ??= random_bytes(4);
        $length = strlen($payload);

        $header = chr(($fin ? 0x80 : 0) | $opcode);
        if ($length < 126) {
            $header .= chr(0x80 | $length);
        } elseif ($length <= 0xFFFF) {
            $header .= chr(0x80 | 126) . pack('n', $length);
        } else {
            $header .= chr(0x80 | 127) . pack('J', $length);
        }

        return $header . $mask . self::applyMask($payload, $mask);
    }

    /**
     * Takes one complete frame from the start of the buffer, or returns null when the buffer holds only part of it.
     */
    public static function decode(string &$buffer): ?WebSocketFrame
    {
        $available = strlen($buffer);
        if ($available < 2) {
            return null;
        }

        $first = ord($buffer[0]);
        $second = ord($buffer[1]);
        $masked = ($second & 0x80) !== 0;
        $length = $second & 0x7F;
        $offset = 2;

        if ($length === 126) {
            if ($available < 4) {
                return null;
            }
            $length = unpack('n', $buffer, 2)[1];
            $offset = 4;
        } elseif ($length === 127) {
            if ($available < 10) {
                return null;
            }
            $length = unpack('J', $buffer, 2)[1];
            $offset = 10;
        }

        $mask = null;
        if ($masked) {
            if ($available < $offset + 4) {
                return null;
            }
            $mask = substr($buffer, $offset, 4);
            $offset += 4;
        }

        if ($available < $offset + $length) {
            return null;
        }

        $payload = substr($buffer, $offset, $length);
        if ($mask !== null) {
            $payload = self::applyMask($payload, $mask);
        }

        $buffer = substr($buffer, $offset + $length);

        return new WebSocketFrame(($first & 0x80) !== 0, $first & 0x0F, $payload);
    }

    private static function applyMask(string $payload, string $mask): string
    {
        $length = strlen($payload);
        if ($length === 0) {
            return '';
        }

        return $payload ^ str_repeat($mask, intdiv($length, 4) + 1);
    }
}
