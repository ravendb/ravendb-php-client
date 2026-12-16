<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\Security\AuthorizationException;
use RavenDB\Http\RavenCommand;

class UpdatePullReplicationAsSinkOperation implements MaintenanceOperationInterface
{
    private PullReplicationAsSink $pullReplication;
    private bool $useServerCertificate;

    public function __construct(?PullReplicationAsSink $pullReplication, bool $useServerCertificate = false)
    {
        if ($pullReplication === null) {
            throw new IllegalArgumentException("PullReplication cannot be null");
        }

        if ($pullReplication->getCertificateWithPrivateKey() !== null) {
            if ($useServerCertificate) {
                throw new IllegalArgumentException(
                    "When useServerCertificate is set to true, CertificateWithPrivateKey should be null to use server certificate."
                );
            }

            if (!$pullReplication->hasPrivateKey()) {
                throw new AuthorizationException("Certificate with private key is required");
            }
        }

        $this->pullReplication = $pullReplication;
        $this->useServerCertificate = $useServerCertificate;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdatePullReplicationAsSinkCommand($this->pullReplication, $this->useServerCertificate);
    }
}
