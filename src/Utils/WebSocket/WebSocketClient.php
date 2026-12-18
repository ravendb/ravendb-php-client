<?php

namespace RavenDB\Utils\WebSocket;

use RavenDB\Auth\AuthOptions;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\ExceptionSchema;
use RavenDB\Exceptions\RavenException;
use RavenDB\Extensions\JsonExtensions;
use Throwable;

/**
 * Minimal blocking RFC 6455 client: text messages only, no extensions. Nothing is read unless receive() is called.
 */
class WebSocketClient
{
    private const ACCEPT_GUID = '258EAFA5-E914-47DA-95CA-C5AB0DC85B11';
    private const READ_CHUNK = 65536;

    /** @var resource|null */
    private $socket;
    private string $buffer;
    private string $fragments = '';
    private bool $inFragmentedMessage = false;

    /**
     * @param resource $socket
     */
    private function __construct($socket, string $buffer)
    {
        $this->socket = $socket;
        $this->buffer = $buffer;
    }

    public static function connect(string $url, ?AuthOptions $authOptions, float $timeoutSeconds): WebSocketClient
    {
        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        if ($parts === false || !isset($parts['host']) || !in_array($scheme, ['ws', 'wss'], true)) {
            throw new WebSocketException('Invalid WebSocket url: ' . $url);
        }

        $secured = $scheme === 'wss';
        $host = $parts['host'];
        $port = $parts['port'] ?? ($secured ? 443 : 80);
        $path = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');
        $deadline = hrtime(true) + (int)($timeoutSeconds * 1e9);

        $context = stream_context_create([
            'socket' => ['tcp_nodelay' => true],
            'ssl' => $secured ? self::sslOptions($host, $authOptions) : [],
        ]);

        $socket = @stream_socket_client(
            ($secured ? 'tls://' : 'tcp://') . $host . ':' . $port,
            $errorCode,
            $errorMessage,
            $timeoutSeconds,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if ($socket === false) {
            throw new WebSocketException('Unable to connect to ' . $url . ': ' . $errorMessage);
        }

        try {
            return self::handshake($socket, $url, $host . (isset($parts['port']) ? ':' . $port : ''), $path, $deadline);
        } catch (Throwable $e) {
            fclose($socket);
            throw $e;
        }
    }

    private static function sslOptions(string $host, ?AuthOptions $authOptions): array
    {
        $options = ['peer_name' => $host];

        if ($authOptions !== null && $authOptions->getType()?->isPem()) {
            if (!empty($authOptions->getCertificatePath())) {
                $options['local_cert'] = $authOptions->getCertificatePath();
            }
            if (!empty($authOptions->getPassword())) {
                $options['passphrase'] = $authOptions->getPassword();
            }
            if (!empty($authOptions->getCaFile())) {
                $options['cafile'] = $authOptions->getCaFile();
            }
            if (!empty($authOptions->getCaPath())) {
                $options['capath'] = $authOptions->getCaPath();
            }
        }

        return $options;
    }

    /**
     * @param resource $socket
     */
    private static function handshake($socket, string $url, string $hostHeader, string $path, int $deadline): WebSocketClient
    {
        $key = base64_encode(random_bytes(16));

        self::writeAll($socket, "GET " . $path . " HTTP/1.1\r\n" .
            "Host: " . $hostHeader . "\r\n" .
            "Upgrade: websocket\r\n" .
            "Connection: Upgrade\r\n" .
            "Sec-WebSocket-Key: " . $key . "\r\n" .
            "Sec-WebSocket-Version: 13\r\n\r\n");

        $response = '';
        while (($headerEnd = strpos($response, "\r\n\r\n")) === false) {
            $chunk = self::read($socket, $deadline);
            if ($chunk === null) {
                throw new WebSocketException('Timeout while waiting for the WebSocket handshake of ' . $url);
            }
            $response .= $chunk;
        }

        $head = substr($response, 0, $headerEnd);
        $rest = substr($response, $headerEnd + 4);
        $lines = explode("\r\n", $head);
        $status = (int)(explode(' ', $lines[0])[1] ?? 0);

        $headers = [];
        foreach (array_slice($lines, 1) as $line) {
            [$name, $value] = array_pad(explode(':', $line, 2), 2, '');
            $headers[strtolower(trim($name))] = trim($value);
        }

        if ($status !== 101) {
            throw self::errorFromResponse($socket, $url, $status, $headers, $rest, $deadline);
        }

        $expectedAccept = base64_encode(sha1($key . self::ACCEPT_GUID, true));
        if (($headers['sec-websocket-accept'] ?? null) !== $expectedAccept) {
            throw new WebSocketException('Invalid Sec-WebSocket-Accept in the handshake of ' . $url);
        }

        return new WebSocketClient($socket, $rest);
    }

    /**
     * @param resource $socket
     */
    private static function errorFromResponse($socket, string $url, int $status, array $headers, string $body, int $deadline): RavenException
    {
        $chunked = str_contains(strtolower($headers['transfer-encoding'] ?? ''), 'chunked');
        $contentLength = isset($headers['content-length']) ? (int)$headers['content-length'] : null;

        while (true) {
            if ($chunked && (str_contains($body, "\r\n0\r\n\r\n") || str_starts_with($body, "0\r\n\r\n"))) {
                break;
            }
            if ($contentLength !== null && strlen($body) >= $contentLength) {
                break;
            }
            try {
                $chunk = self::read($socket, $deadline);
            } catch (WebSocketException) {
                break;
            }
            if ($chunk === null) {
                break;
            }
            $body .= $chunk;
        }

        if ($chunked) {
            $body = self::decodeChunked($body);
        }

        try {
            /** @var ExceptionSchema $schema */
            $schema = JsonExtensions::getDefaultMapper()->deserialize($body, ExceptionSchema::class, 'json');
            if ($schema->getType() !== null) {
                return ExceptionDispatcher::get($schema, $status);
            }
        } catch (Throwable) {
            // not a RavenDB error body, reported as is below
        }

        return new WebSocketException('WebSocket handshake of ' . $url . ' failed with status code ' . $status . ': ' . $body);
    }

    private static function decodeChunked(string $body): string
    {
        $decoded = '';
        while (($lineEnd = strpos($body, "\r\n")) !== false) {
            $size = hexdec(trim(substr($body, 0, $lineEnd)));
            if ($size === 0) {
                break;
            }
            $decoded .= substr($body, $lineEnd + 2, $size);
            $body = substr($body, $lineEnd + 2 + $size + 2);
        }

        return $decoded;
    }

    public function isOpen(): bool
    {
        return $this->socket !== null;
    }

    public function sendText(string $text): void
    {
        $this->send(WebSocketFrame::OPCODE_TEXT, $text);
    }

    /**
     * Returns the next text message, or null when the deadline (hrtime nanoseconds) passes first.
     *
     * @throws WebSocketException when the connection is closed
     */
    public function receive(int $deadline): ?string
    {
        while (true) {
            while (($frame = WebSocketFrame::decode($this->buffer)) !== null) {
                $message = $this->handleFrame($frame);
                if ($message !== null) {
                    return $message;
                }
            }

            $this->assertOpen();
            $chunk = self::read($this->socket, $deadline);
            if ($chunk === null) {
                return null;
            }
            $this->buffer .= $chunk;
        }
    }

    private function handleFrame(WebSocketFrame $frame): ?string
    {
        switch ($frame->opcode) {
            case WebSocketFrame::OPCODE_PING:
                $this->send(WebSocketFrame::OPCODE_PONG, $frame->payload);
                return null;
            case WebSocketFrame::OPCODE_PONG:
                return null;
            case WebSocketFrame::OPCODE_CLOSE:
                $this->closeWith($frame->payload);
                $code = strlen($frame->payload) >= 2 ? unpack('n', $frame->payload)[1] : null;
                throw new WebSocketException('WebSocket closed by the server' . ($code !== null ? ' with code ' . $code : '') . '.');
            case WebSocketFrame::OPCODE_CONTINUATION:
                if (!$this->inFragmentedMessage) {
                    throw new WebSocketException('Unexpected WebSocket continuation frame.');
                }
                $this->fragments .= $frame->payload;
                break;
            default:
                if ($this->inFragmentedMessage) {
                    throw new WebSocketException('Unexpected WebSocket data frame inside a fragmented message.');
                }
                $this->inFragmentedMessage = true;
                $this->fragments = $frame->payload;
        }

        if (!$frame->fin) {
            return null;
        }

        $message = $this->fragments;
        $this->fragments = '';
        $this->inFragmentedMessage = false;

        return $message;
    }

    public function close(): void
    {
        $this->closeWith(pack('n', 1000));
    }

    private function closeWith(string $payload): void
    {
        if ($this->socket === null) {
            return;
        }

        try {
            $this->send(WebSocketFrame::OPCODE_CLOSE, $payload);
        } catch (Throwable) {
            // the connection is already gone
        }

        if ($this->socket !== null) {
            fclose($this->socket);
            $this->socket = null;
        }
    }

    private function send(int $opcode, string $payload): void
    {
        $this->assertOpen();

        try {
            self::writeAll($this->socket, WebSocketFrame::encode($opcode, $payload));
        } catch (WebSocketException $e) {
            fclose($this->socket);
            $this->socket = null;
            throw $e;
        }
    }

    private function assertOpen(): void
    {
        if ($this->socket === null) {
            throw new WebSocketException('WebSocket is closed.');
        }
    }

    /**
     * @param resource $socket
     */
    private static function writeAll($socket, string $data): void
    {
        while ($data !== '') {
            $written = @fwrite($socket, $data);
            if ($written === false || $written === 0) {
                throw new WebSocketException('Unable to write to the WebSocket.');
            }
            $data = substr($data, $written);
        }
    }

    /**
     * @param resource $socket
     */
    private static function read($socket, int $deadline): ?string
    {
        $remaining = $deadline - hrtime(true);
        if ($remaining <= 0) {
            return null;
        }

        stream_set_timeout($socket, intdiv($remaining, 1_000_000_000), intdiv($remaining % 1_000_000_000, 1000));
        $data = @fread($socket, self::READ_CHUNK);

        if ($data === false || $data === '') {
            if (stream_get_meta_data($socket)['timed_out']) {
                return null;
            }
            throw new WebSocketException('WebSocket connection was closed.');
        }

        return $data;
    }
}
