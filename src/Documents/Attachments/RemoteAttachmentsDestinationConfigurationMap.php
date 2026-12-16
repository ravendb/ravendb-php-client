<?php

namespace RavenDB\Documents\Attachments;

use RavenDB\Type\TypedMap;

class RemoteAttachmentsDestinationConfigurationMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(RemoteAttachmentsDestinationConfiguration::class);
    }
}
