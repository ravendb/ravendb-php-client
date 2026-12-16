<?php

namespace tests\RavenDB\Test\Issues\RDBC_204Test;

use tests\RavenDB\RemoteTestBase;

class RDBC_204Test extends RemoteTestBase
{
    private const string DOC_ID = "users/1-A";

    public function testCanPatchWithByteProperty(): void
    {
        $this->assertCanPatchProperty("byte", 1, 123, 234);
    }

    public function testCanPatchWithShortProperty(): void
    {
        $this->assertCanPatchProperty("short", 1, 123, 234);
    }

    public function testCanPatchWithIntProperty(): void
    {
        $this->assertCanPatchProperty("int", 1, 123, 234);
    }

    public function testCanPatchWithUIntProperty(): void
    {
        $this->assertCanPatchProperty("uint", 1, 123, 234);
    }

    public function testCanPatchWithLongProperty(): void
    {
        $this->assertCanPatchProperty("long", 1, 123, 234);
    }

    public function testCanPatchWithULongProperty(): void
    {
        $this->assertCanPatchProperty("ulong", 1, 123, 234);
    }

    public function testCanPatchWithGuidProperty(): void
    {
        $this->assertCanPatchProperty(
            "guid",
            "03020100-0504-0706-0809-0a0b0c0d0e0f",
            "0302017b-0504-0706-0809-0a0b0c0d0e0f",
            "0302ea7b-0504-0706-0809-0a0b0c0d0e0f"
        );
    }

    public function testCanPatchWithDecimalProperty(): void
    {
        $this->assertCanPatchProperty("decimal", 1.0, 123.4, 234.56);
    }

    public function testCanPatchWithFloatProperty(): void
    {
        $this->assertCanPatchProperty("float", 1.0, 123.4, 234.56);
    }

    public function testCanPatchWithDoubleProperty(): void
    {
        $this->assertCanPatchProperty("double", 1.0, 123.4, 234.56);
    }

    public function testCanPatchWithBoolProperty(): void
    {
        $this->assertCanPatchProperty("bool", false, true, false);
    }

    public function testCanPatchWithStringProperty(): void
    {
        $this->assertCanPatchProperty("string", "1", "123", "234");
    }

    private function assertCanPatchProperty(string $property, mixed $initial, mixed $patchedById, mixed $patchedByEntity): void
    {
        $setter = "set" . ucfirst($property);
        $getter = "get" . ucfirst($property);

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->$setter($initial);
                $session->store($user, self::DOC_ID);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->patch(self::DOC_ID, $property, $patchedById);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loaded = $session->load(User::class, self::DOC_ID);
                $this->assertSame($patchedById, $loaded->$getter());

                $session->advanced()->patch($loaded, $property, $patchedByEntity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loaded = $session->load(User::class, self::DOC_ID);
                $this->assertSame($patchedByEntity, $loaded->$getter());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
