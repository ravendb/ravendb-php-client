<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Type\ValueObjectInterface;

class CertificateUsage implements ValueObjectInterface
{
    public const RAVEN_SERVER = 'RavenServer';
    public const RAVEN_SERVER_FOR_COMMUNICATION = 'RavenServerForCommunication';
    public const CLIENT = 'Client';
    public const SSO_SERVER = 'SsoServer';
    public const SSO_CLIENT = 'SsoClient';
    public const WELL_KNOWN_ISSUER = 'WellKnownIssuer';

    private string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function ravenServer(): CertificateUsage
    {
        return new CertificateUsage(self::RAVEN_SERVER);
    }

    public static function ravenServerForCommunication(): CertificateUsage
    {
        return new CertificateUsage(self::RAVEN_SERVER_FOR_COMMUNICATION);
    }

    public static function client(): CertificateUsage
    {
        return new CertificateUsage(self::CLIENT);
    }

    public static function ssoServer(): CertificateUsage
    {
        return new CertificateUsage(self::SSO_SERVER);
    }

    public static function ssoClient(): CertificateUsage
    {
        return new CertificateUsage(self::SSO_CLIENT);
    }

    public static function wellKnownIssuer(): CertificateUsage
    {
        return new CertificateUsage(self::WELL_KNOWN_ISSUER);
    }
}
