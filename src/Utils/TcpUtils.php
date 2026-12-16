<?php

namespace RavenDB\Utils;

use Closure;
use RavenDB\Auth\AuthOptions;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\Security\AuthorizationException;
use RavenDB\ServerWide\Commands\TcpConnectionInfo;
use RavenDB\ServerWide\Tcp\SupportedFeatures;
use RavenDB\ServerWide\Tcp\TcpJsonStream;
use RavenDB\Type\Duration;
use Throwable;

class TcpUtils
{
    public static function connect(string $url, ?string $serverCertificate, ?AuthOptions $authOptions, ?Duration $timeout = null): TcpJsonStream
    {
        $parts = parse_url($url);
        if ($parts === false || !isset($parts['host'], $parts['port'])) {
            throw new IllegalStateException("Invalid TCP url: " . $url);
        }

        $secured = $serverCertificate !== null;
        $sslOptions = $secured ? self::sslOptions($authOptions) : [];

        $context = stream_context_create([
            'socket' => ['tcp_nodelay' => true],
            'ssl' => $sslOptions,
        ]);

        $timeoutSeconds = $timeout !== null ? $timeout->toMillis() / 1000 : (float)ini_get('default_socket_timeout');

        $socket = @stream_socket_client(
            ($secured ? "tls://" : "tcp://") . $parts['host'] . ":" . $parts['port'],
            $errorCode,
            $errorMessage,
            $timeoutSeconds,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if ($socket === false) {
            throw new IllegalStateException("Unable to connect to " . $url . ": " . $errorMessage);
        }

        if ($secured) {
            self::assertServerCertificate($socket, $serverCertificate, $url);
        }

        if ($timeout !== null) {
            $seconds = intdiv($timeout->toMillis(), 1000);
            stream_set_timeout($socket, $seconds, ($timeout->toMillis() % 1000) * 1000);
        }

        return new TcpJsonStream($socket, $url);
    }

    private static function sslOptions(?AuthOptions $authOptions): array
    {
        $options = [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
            'capture_peer_cert' => true,
        ];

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
    private static function assertServerCertificate($socket, string $expectedCertificate, string $url): void
    {
        $peerCertificate = stream_context_get_params($socket)['options']['ssl']['peer_certificate'] ?? null;

        $pem = null;
        if ($peerCertificate === null || !openssl_x509_export($peerCertificate, $pem)) {
            fclose($socket);
            throw new AuthorizationException("Unable to read the server certificate of " . $url);
        }

        $der = base64_decode(preg_replace('/-----[^-]+-----|\s/', '', $pem));
        if ($der !== base64_decode($expectedCertificate)) {
            fclose($socket);
            throw new AuthorizationException("Invalid server certificate of " . $url);
        }
    }

    /**
     * Connects to the first reachable url of the TCP info and runs the negotiation on it.
     *
     * @param Closure(string $url, TcpConnectionInfo $info, TcpJsonStream $stream): SupportedFeatures $negotiationCallback
     */
    public static function connectSecuredTcpSocket(
        TcpConnectionInfo $info,
        ?string           $serverCertificate,
        ?AuthOptions      $authOptions,
        Closure           $negotiationCallback,
        ?Duration         $timeout = null
    ): ConnectSecuredTcpSocketResult
    {
        foreach ($info->getUrls() ?? [] as $url) {
            try {
                return self::connectAndNegotiate($url, $info, $serverCertificate, $authOptions, $negotiationCallback, $timeout);
            } catch (Throwable) {
                // try the next url, the info url below reports the error
            }
        }

        return self::connectAndNegotiate($info->getUrl(), $info, $serverCertificate, $authOptions, $negotiationCallback, $timeout);
    }

    private static function connectAndNegotiate(
        string       $url,
        TcpConnectionInfo $info,
        ?string      $serverCertificate,
        ?AuthOptions $authOptions,
        Closure      $negotiationCallback,
        ?Duration    $timeout
    ): ConnectSecuredTcpSocketResult
    {
        $stream = self::connect($url, $serverCertificate, $authOptions, $timeout);
        try {
            $supportedFeatures = $negotiationCallback($url, $info, $stream);
        } catch (Throwable $e) {
            $stream->close();
            throw $e;
        }

        return new ConnectSecuredTcpSocketResult($url, $stream, $supportedFeatures);
    }
}
