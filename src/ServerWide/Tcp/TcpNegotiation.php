<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Exceptions\IllegalArgumentException;

class TcpNegotiation
{
    public const OUT_OF_RANGE_STATUS = -1;
    public const DROP_STATUS = -2;

    public static function negotiateProtocolVersion(TcpJsonStream $stream, TcpNegotiateParameters $parameters): SupportedFeatures
    {
        $currentRef = $parameters->version;

        while (true) {
            self::sendTcpVersionInfo($stream, $parameters, $currentRef);

            /** @var NegotiationResponse $response */
            $response = ($parameters->readResponseAndGetVersionCallback)($parameters->destinationUrl);
            $version = $response->getVersion();
            $dataCompression = $response->getLicensedFeatures()?->isDataCompression() ?? false;

            if ($version == $currentRef) {
                break;
            }

            if ($version == self::DROP_STATUS) {
                return TcpConnectionHeaderMessage::getSupportedFeaturesFor(OperationTypes::drop(), TcpConnectionHeaderMessage::DROP_BASE_LINE);
            }

            $status = TcpConnectionHeaderMessage::operationVersionSupported($parameters->operation, $version, $currentRef);
            if ($status->isOutOfRange()) {
                self::sendTcpVersionInfo($stream, $parameters, self::OUT_OF_RANGE_STATUS);
                throw new IllegalArgumentException("The " . $parameters->operation . " version " . $parameters->version
                    . " is out of range, our lowest version is " . $currentRef);
            }
        }

        return TcpConnectionHeaderMessage::getSupportedFeaturesFor($parameters->operation, $currentRef)
            ->withDataCompression($dataCompression);
    }

    private static function sendTcpVersionInfo(TcpJsonStream $stream, TcpNegotiateParameters $parameters, int $currentVersion): void
    {
        $header = new TcpConnectionHeaderMessage();
        $header->setDatabaseName($parameters->database);
        $header->setOperation($parameters->operation);
        $header->setSourceNodeTag($parameters->sourceNodeTag);
        $header->setOperationVersion($currentVersion);
        $header->setAuthorizeInfo($parameters->authorizeInfo);
        $header->setServerId($parameters->destinationServerId);
        $header->setLicensedFeatures($parameters->licensedFeatures);

        $stream->write($header->toJson());
    }
}
