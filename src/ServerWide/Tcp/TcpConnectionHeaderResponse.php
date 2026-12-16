<?php

namespace RavenDB\ServerWide\Tcp;

class TcpConnectionHeaderResponse
{
    private TcpConnectionStatus $status;
    private ?string $message;
    private int $version;
    private ?LicensedFeatures $licensedFeatures;

    public function __construct(TcpConnectionStatus $status, ?string $message, int $version, ?LicensedFeatures $licensedFeatures)
    {
        $this->status = $status;
        $this->message = $message;
        $this->version = $version;
        $this->licensedFeatures = $licensedFeatures;
    }

    public static function fromArray(array $json): TcpConnectionHeaderResponse
    {
        return new TcpConnectionHeaderResponse(
            new TcpConnectionStatus($json['Status']),
            $json['Message'] ?? null,
            $json['Version'] ?? 0,
            LicensedFeatures::fromArray($json['LicensedFeatures'] ?? null)
        );
    }

    public function getStatus(): TcpConnectionStatus
    {
        return $this->status;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getLicensedFeatures(): ?LicensedFeatures
    {
        return $this->licensedFeatures;
    }
}
