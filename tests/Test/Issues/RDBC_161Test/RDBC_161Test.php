<?php

namespace tests\RavenDB\Test\Issues\RDBC_161Test;

use tests\RavenDB\RemoteTestBase;

class RDBC_161Test extends RemoteTestBase
{
    private const string DOC_ID = "users/1-A";

    public function testCanPatchWithByteArray(): void
    {
        $password = array_fill(0, 10, 0);
        $password[0] = 1;

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setPassword(self::toBase64($password));
                $session->store($user, self::DOC_ID);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $password[0] = 2;
                $session->advanced()->patch(self::DOC_ID, "password", self::toBase64($password));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var User $loaded */
                $loaded = $session->load(User::class, self::DOC_ID);
                $this->assertSame(self::toBase64($password), $loaded->getPassword());

                $password[1] = 3;
                $session->advanced()->patch($loaded, "password", self::toBase64($password));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var User $loaded */
                $loaded = $session->load(User::class, self::DOC_ID);
                $this->assertSame(self::toBase64($password), $loaded->getPassword());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function toBase64(array $bytes): string
    {
        return base64_encode(pack("C*", ...$bytes));
    }
}
