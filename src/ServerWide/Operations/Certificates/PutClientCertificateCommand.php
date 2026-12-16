<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Primitives\SharpEnum;
use RavenDB\Utils\RaftIdGenerator;

class PutClientCertificateCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $certificate;
    private DatabaseAccessArray $permissions;
    private string $name;
    private ?SecurityClearance $clearance = null;
    private ?string $twoFactorAuthenticationKey;

    public function __construct(
        ?string $name,
        ?string $certificate,
        ?DatabaseAccessArray $permissions,
        ?SecurityClearance $clearance = null,
        ?string $twoFactorAuthenticationKey = null
    ) {
        parent::__construct();

        if ($certificate == null) {
            throw new IllegalArgumentException('Certificate cannot be null');
        }

        if ($permissions == null) {
            throw new IllegalArgumentException('Permissions cannot be null');
        }

        $this->certificate = $certificate;
        $this->permissions = $permissions;
        $this->name = $name;
        $this->clearance = $clearance;
        $this->twoFactorAuthenticationKey = $twoFactorAuthenticationKey;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/certificates";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $request =  new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT);

        $permissions = [];

        foreach ($this->permissions as $key => $value) {
            $permissions[$key] = SharpEnum::value($value);
        }

        $body = [
            'Name' => $this->name,
            'Certificate' => $this->certificate,
            'SecurityClearance' => SharpEnum::value($this->clearance->getValue()),
            'Permissions' => count($permissions) ? $permissions : null
        ];

        if ($this->twoFactorAuthenticationKey !== null) {
            $body['TwoFactorAuthenticationKey'] = $this->twoFactorAuthenticationKey;
        }

        $request->setOptions([
            'headers' => [
                'Accept' => 'application/json',
            ],
            'json' => $body
        ]);

        return $request;
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
