<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\StringArray;
use RavenDB\Utils\RaftIdGenerator;

class EditClientCertificateCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $thumbprint;
    private DatabaseAccessArray $permissions;
    private string $name;
    private SecurityClearance $clearance;
    private bool $disabled;
    private ?StringArray $ssoServerPublicKeyPinningHashes;
    private ?bool $allowAnySsoServer;
    private ?SsoIdentifierArray $ssoIdentifiers;

    public function __construct(
        string $thumbprint,
        string $name,
        DatabaseAccessArray $permissions,
        SecurityClearance $clearance,
        bool $disabled = false,
        ?StringArray $ssoServerPublicKeyPinningHashes = null,
        ?bool $allowAnySsoServer = null,
        ?SsoIdentifierArray $ssoIdentifiers = null
    ) {
        parent::__construct();

        $this->thumbprint = $thumbprint;
        $this->name = $name;
        $this->permissions = $permissions;
        $this->clearance = $clearance;
        $this->disabled = $disabled;
        $this->ssoServerPublicKeyPinningHashes = $ssoServerPublicKeyPinningHashes;
        $this->allowAnySsoServer = $allowAnySsoServer;
        $this->ssoIdentifiers = $ssoIdentifiers;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/admin/certificates/edit';
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $request = new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);

        $definition = [
            'Thumbprint' => $this->thumbprint,
            'Name' => $this->name,
            'SecurityClearance' => $this->clearance->getValue(),
            'Disabled' => $this->disabled,
            'Permissions' => $this->getMapper()->normalize($this->permissions),
        ];

        if ($this->ssoServerPublicKeyPinningHashes !== null) {
            $definition['SsoServerPublicKeyPinningHashes'] = $this->ssoServerPublicKeyPinningHashes->getArrayCopy();
        }

        if ($this->allowAnySsoServer !== null) {
            $definition['AllowAnySsoServer'] = $this->allowAnySsoServer;
        }

        if ($this->ssoIdentifiers !== null) {
            $definition['SsoIdentifiers'] = array_map(function (SsoIdentifier $id) {
                $identifier = [
                    'Provider' => $id->getProvider()->getValue(),
                    'Identifier' => $id->getIdentifier(),
                ];
                if (!empty($id->getDomain())) {
                    $identifier['Domain'] = $id->getDomain();
                }
                return $identifier;
            }, $this->ssoIdentifiers->getArrayCopy());
        }

        $request->setOptions([
            'headers' => [
                'Accept' => 'application/json',
            ],
            'json' => $definition
        ]);

        return $request;
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
