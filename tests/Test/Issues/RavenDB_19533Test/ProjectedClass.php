<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19533Test;

use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\User;

class ProjectedClass
{
    public ?User $user = null;
    public ?Address $address = null;
}
