<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\TimeoutException;

/**
 * Blocking reader and writer of the concatenated JSON objects RavenDB exchanges over a TCP connection.
 * Whitespace between objects (the server's heartbeat is "\r\n") is skipped.
 */
class TcpJsonStream
{
    private const READ_CHUNK_SIZE = 65536;

    /** @var resource */
    private $socket;
    private string $url;

    private string $buffer = '';
    private int $scanPosition = 0;
    private int $objectStart = -1;
    private int $depth = 0;
    private bool $inString = false;

    /**
     * @param resource $socket
     */
    public function __construct($socket, string $url)
    {
        $this->socket = $socket;
        $this->url = $url;
    }

    /**
     * @return resource
     */
    public function getSocket()
    {
        return $this->socket;
    }

    public function isOpen(): bool
    {
        return is_resource($this->socket);
    }

    public function write(array $json): void
    {
        $payload = json_encode($json, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $written = 0;
        $length = strlen($payload);
        while ($written < $length) {
            $result = $this->isOpen() ? @fwrite($this->socket, substr($payload, $written)) : false;
            if ($result === false || $result === 0) {
                throw new IllegalStateException("Failed to write to the TCP connection to " . $this->url);
            }
            $written += $result;
        }
    }

    public function readNextObject(): array
    {
        while (true) {
            $json = $this->tryExtractObject();
            if ($json !== null) {
                return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            }

            $this->readMore();
        }
    }

    public function append(string $data): void
    {
        $this->buffer .= $data;
    }

    public function tryExtractObject(): ?string
    {
        $length = strlen($this->buffer);
        $position = $this->scanPosition;

        while ($position < $length) {
            if ($this->objectStart < 0) {
                $position += strspn($this->buffer, " \t\r\n", $position);
                if ($position >= $length) {
                    break;
                }

                if ($this->buffer[$position] !== '{') {
                    throw new IllegalStateException("Unexpected character '" . $this->buffer[$position] . "' between JSON objects received from " . $this->url);
                }

                $this->objectStart = $position++;
                $this->depth = 1;
                continue;
            }

            if ($this->inString) {
                $position += strcspn($this->buffer, "\"\\", $position);
                if ($position >= $length) {
                    break;
                }

                if ($this->buffer[$position] === '\\') {
                    if ($position + 1 >= $length) {
                        break;
                    }
                    $position += 2;
                    continue;
                }

                $this->inString = false;
                $position++;
                continue;
            }

            $position += strcspn($this->buffer, "{}\"", $position);
            if ($position >= $length) {
                break;
            }

            $char = $this->buffer[$position++];
            if ($char === '"') {
                $this->inString = true;
            } elseif ($char === '{') {
                $this->depth++;
            } elseif (--$this->depth === 0) {
                $json = substr($this->buffer, $this->objectStart, $position - $this->objectStart);
                $this->buffer = substr($this->buffer, $position);
                $this->scanPosition = 0;
                $this->objectStart = -1;
                return $json;
            }
        }

        if ($this->objectStart < 0) {
            $this->buffer = substr($this->buffer, $position);
            $position = 0;
        }

        $this->scanPosition = $position;
        return null;
    }

    private function readMore(): void
    {
        if (!$this->isOpen()) {
            throw new IllegalStateException("The TCP connection to " . $this->url . " is closed.");
        }

        $data = @fread($this->socket, self::READ_CHUNK_SIZE);
        if ($data !== false && $data !== '') {
            $this->buffer .= $data;
            return;
        }

        if (stream_get_meta_data($this->socket)['timed_out']) {
            throw new TimeoutException("No data was received over the TCP connection to " . $this->url . " within the connection stream timeout.");
        }

        if (feof($this->socket)) {
            throw new IllegalStateException("The TCP connection to " . $this->url . " was closed by the server.");
        }
    }

    public function close(): void
    {
        if ($this->isOpen()) {
            @fclose($this->socket);
        }
    }
}
