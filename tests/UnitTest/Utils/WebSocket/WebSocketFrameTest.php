<?php

namespace tests\RavenDB\UnitTest\Utils\WebSocket;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use RavenDB\Utils\WebSocket\WebSocketFrame;

class WebSocketFrameTest extends TestCase
{
    #[TestWith([0])]
    #[TestWith([125])]
    #[TestWith([126])]
    #[TestWith([65535])]
    #[TestWith([65536])]
    public function testEncodedClientFrameIsMaskedAndDecodesBack(int $length): void
    {
        $payload = $length > 0 ? random_bytes($length) : '';
        $encoded = WebSocketFrame::encode(WebSocketFrame::OPCODE_TEXT, $payload, true, "\x01\x02\x03\x04");

        $this->assertSame(0x81, ord($encoded[0]));
        $this->assertSame(0x80, ord($encoded[1]) & 0x80);

        $buffer = $encoded . "rest";
        $frame = WebSocketFrame::decode($buffer);

        $this->assertNotNull($frame);
        $this->assertTrue($frame->fin);
        $this->assertSame(WebSocketFrame::OPCODE_TEXT, $frame->opcode);
        $this->assertSame($payload, $frame->payload);
        $this->assertSame("rest", $buffer);
    }

    public function testDecodeWaitsForTheWholeFrame(): void
    {
        $frame = self::serverFrame(0x81, str_repeat("x", 300));

        $buffer = '';
        foreach (str_split($frame, 7) as $part) {
            $this->assertNull(WebSocketFrame::decode($buffer));
            $buffer .= $part;
        }

        $decoded = WebSocketFrame::decode($buffer);
        $this->assertSame(str_repeat("x", 300), $decoded->payload);
        $this->assertSame('', $buffer);
    }

    public function testDecodesFragmentsAndInterleavedControlFrames(): void
    {
        $buffer = self::serverFrame(0x01, "[{\"a\":")
            . self::serverFrame(0x89, "ping")
            . self::serverFrame(0x80, "1}]");

        $first = WebSocketFrame::decode($buffer);
        $ping = WebSocketFrame::decode($buffer);
        $last = WebSocketFrame::decode($buffer);

        $this->assertFalse($first->fin);
        $this->assertSame(WebSocketFrame::OPCODE_TEXT, $first->opcode);
        $this->assertTrue($ping->isControl());
        $this->assertSame(WebSocketFrame::OPCODE_PING, $ping->opcode);
        $this->assertSame("ping", $ping->payload);
        $this->assertTrue($last->fin);
        $this->assertSame(WebSocketFrame::OPCODE_CONTINUATION, $last->opcode);
        $this->assertSame("[{\"a\":1}]", $first->payload . $last->payload);
    }

    private static function serverFrame(int $firstByte, string $payload): string
    {
        $length = strlen($payload);
        if ($length < 126) {
            return chr($firstByte) . chr($length) . $payload;
        }

        return chr($firstByte) . chr(126) . pack('n', $length) . $payload;
    }
}
