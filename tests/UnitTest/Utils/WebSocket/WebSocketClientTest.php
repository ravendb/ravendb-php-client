<?php

namespace tests\RavenDB\UnitTest\Utils\WebSocket;

use PHPUnit\Framework\TestCase;
use RavenDB\Utils\WebSocket\WebSocketClient;
use RavenDB\Utils\WebSocket\WebSocketException;
use RavenDB\Utils\WebSocket\WebSocketFrame;
use ReflectionClass;

class WebSocketClientTest extends TestCase
{
    /** @var resource */
    private $server;
    private WebSocketClient $client;

    protected function setUp(): void
    {
        [$clientSocket, $this->server] = stream_socket_pair(
            DIRECTORY_SEPARATOR === '\\' ? STREAM_PF_INET : STREAM_PF_UNIX,
            STREAM_SOCK_STREAM,
            STREAM_IPPROTO_IP
        );

        $class = new ReflectionClass(WebSocketClient::class);
        $this->client = $class->newInstanceWithoutConstructor();
        $class->getConstructor()->invoke($this->client, $clientSocket, '');
    }

    protected function tearDown(): void
    {
        $this->client->close();
        fclose($this->server);
    }

    public function testReassemblesFragmentedMessageAndAnswersPingInBetween(): void
    {
        fwrite($this->server, self::serverFrame(0x01, '[{"a":')
            . self::serverFrame(0x89, 'hb')
            . self::serverFrame(0x80, '1}]'));

        $this->assertSame('[{"a":1}]', $this->client->receive(self::deadline()));

        $buffer = fread($this->server, 1024);
        $pong = WebSocketFrame::decode($buffer);
        $this->assertSame(WebSocketFrame::OPCODE_PONG, $pong->opcode);
        $this->assertSame('hb', $pong->payload);
    }

    public function testReturnsNullWhenNothingArrivesBeforeTheDeadline(): void
    {
        $this->assertNull($this->client->receive(hrtime(true) + 50_000_000));
        $this->assertTrue($this->client->isOpen());
    }

    public function testEchoesCloseAndThrows(): void
    {
        fwrite($this->server, self::serverFrame(0x88, pack('n', 1001)));

        try {
            $this->client->receive(self::deadline());
            $this->fail('Expected WebSocketException');
        } catch (WebSocketException $e) {
            $this->assertStringContainsString('1001', $e->getMessage());
        }

        $this->assertFalse($this->client->isOpen());

        $buffer = fread($this->server, 1024);
        $close = WebSocketFrame::decode($buffer);
        $this->assertSame(WebSocketFrame::OPCODE_CLOSE, $close->opcode);
        $this->assertSame(pack('n', 1001), $close->payload);
    }

    public function testThrowsWhenTheConnectionDrops(): void
    {
        fclose($this->server);
        $this->server = fopen('php://memory', 'r');

        $this->expectException(WebSocketException::class);
        $this->client->receive(self::deadline());
    }

    private static function deadline(): int
    {
        return hrtime(true) + 5_000_000_000;
    }

    private static function serverFrame(int $firstByte, string $payload): string
    {
        return chr($firstByte) . chr(strlen($payload)) . $payload;
    }
}
