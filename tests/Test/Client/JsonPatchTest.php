<?php

namespace tests\RavenDB\Test\Client;

use RavenDB\Documents\Commands\Batches\JsonPatchCommandData;
use RavenDB\Documents\Commands\GetDocumentsCommand;
use RavenDB\Documents\Commands\PutDocumentCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\JsonPatchDocument;
use RavenDB\Documents\Operations\JsonPatchOperation;
use RavenDB\Documents\Operations\JsonPatchResult;
use RavenDB\Documents\Operations\PatchStatus;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class JsonPatchTest extends RemoteTestBase
{
    private const DOCUMENT_ID = "docs/1";

    public function testPatchingWithEscaping(): void
    {
        $this->assertPatched(
            [
                "~" => "~",
                "/" => "/",
                "foo/bar~" => "foo/bar~",
                "biscuits" => [["~" => "Nested~"], ["/" => "Nested/"], ["foo/bar~" => "NestedFoo/Bar~"]],
            ],
            (new JsonPatchDocument())
                ->add("/~0", "Hibernating Rhinos1")
                ->replace("/~1", "Hibernating Rhinos2")
                ->add("/foo~1bar~0", "Hibernating Rhinos3")
                ->add("/biscuits/0/~0", "Hibernating Rhinos1")
                ->add("/biscuits/1/~1", "Hibernating Rhinos2")
                ->replace("/biscuits/1/~1", "Hibernating Rhinos replaced")
                ->add("/biscuits/2/foo~1bar~0", "Hibernating Rhinos3"),
            [
                "~" => "Hibernating Rhinos1",
                "/" => "Hibernating Rhinos2",
                "foo/bar~" => "Hibernating Rhinos3",
                "biscuits" => [
                    ["~" => "Hibernating Rhinos1"],
                    ["/" => "Hibernating Rhinos replaced"],
                    ["foo/bar~" => "Hibernating Rhinos3"],
                ],
            ]
        );
    }

    public function testPatchingWithAdd(): void
    {
        $this->assertPatched(["Name" => "The Wall"], (new JsonPatchDocument())->add("/Name", "Hibernating Rhinos"), ["Name" => "Hibernating Rhinos"]);
    }

    public function testPatchingWithAddNonExistentDocId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDocument($store, ["Name" => "The Wall"]);

            $this->assertSendFails(
                $store,
                new JsonPatchOperation(self::DOCUMENT_ID . "1", (new JsonPatchDocument())->add("/Name", "Hibernating Rhinos")),
                "Cannot apply json patch because the document " . self::DOCUMENT_ID . "1 does not exist"
            );
        } finally {
            $store->close();
        }
    }

    public function testPatchingWithReplaceNestedPathEscaping(): void
    {
        $this->assertPatched(
            ["/" => ["Name" => "Hibernating"]],
            (new JsonPatchDocument())->replace("/~1/Name", "Developer"),
            ["/" => ["Name" => "Developer"]]
        );
    }

    public function testPatchingWithAddNestedPath(): void
    {
        $this->assertPatched(
            ["Contact" => ["Name" => "Hibernating"]],
            (new JsonPatchDocument())->add("/Contact/Title", "Developer"),
            ["Contact" => ["Name" => "Hibernating", "Title" => "Developer"]]
        );
    }

    public function testPatchingWithAddNestedPathDoesntExist(): void
    {
        $this->assertPatched(
            ["Contact" => ["City" => "Hadera", "LastName" => "Rhinos"]],
            (new JsonPatchDocument())->add("/Contact/FirstName", "Hibernating"),
            ["Contact" => ["City" => "Hadera", "LastName" => "Rhinos", "FirstName" => "Hibernating"]]
        );
    }

    public function testPatchingWithAddMoreThanOneNonexistentProperty(): void
    {
        $this->assertPatchFails(
            ["Contact" => ["Name" => "Rhinos"]],
            (new JsonPatchDocument())->add("/Contact/FirstName/ExtraProp", "Hiber"),
            "Cannot reach target location. Failed to fetch 'FirstName' in path '/Contact/FirstName/ExtraProp' for operation 'Add'"
        );
    }

    public function testPatchingWithAddToArrayAtTheEnd(): void
    {
        $this->assertPatched(["MyArray" => [1, 2, 4]], (new JsonPatchDocument())->add("/MyArray/-", 5), ["MyArray" => [1, 2, 4, 5]]);
    }

    public function testPatchingWithAddToArrayAtIndex(): void
    {
        $this->assertPatched(["MyArray" => [1, 2, 4]], (new JsonPatchDocument())->add("/MyArray/2", 3), ["MyArray" => [1, 2, 3, 4]]);
    }

    public function testPatchingWithAddToNestedArraysAtIndex(): void
    {
        $this->assertPatched(
            ["MyArray" => [1, 2, [22, 23]]],
            (new JsonPatchDocument())->add("/MyArray/2/1", 100),
            ["MyArray" => [1, 2, [22, 100, 23]]]
        );
    }

    public function testPatchingWithRemove(): void
    {
        $this->assertPatched(["Name" => "The Wall", "City" => "Hadera"], (new JsonPatchDocument())->remove("/Name"), ["City" => "Hadera"]);
    }

    public function testPatchingWithRemoveArrayElement(): void
    {
        $this->assertPatched(["MyArray" => [1, 2, 3]], (new JsonPatchDocument())->remove("/MyArray/1"), ["MyArray" => [1, 3]]);
    }

    public function testPatchingWithReplace(): void
    {
        $this->assertPatched(["Name" => "The Wall"], (new JsonPatchDocument())->replace("/Name", "Hibernating Rhinos"), ["Name" => "Hibernating Rhinos"]);
    }

    public function testPatchingWithReplaceAtNonExistent(): void
    {
        $this->assertPatchFails(
            ["Name" => "The Wall", "Address" => ["City" => "Netanya"]],
            (new JsonPatchDocument())->replace("/Address/NonexistentProperty", "Hibernating Rhinos"),
            "Cannot reach target location. Failed to fetch 'NonexistentProperty' in path '/Address/NonexistentProperty' for operation 'Replace'"
        );
    }

    public function testPatchingWithReplaceArrayElement(): void
    {
        $this->assertPatched(["MyArray" => [1, 2, 4]], (new JsonPatchDocument())->replace("/MyArray/1", 100), ["MyArray" => [1, 100, 4]]);
    }

    public function testPatchingWithMove(): void
    {
        $this->assertPatched(["Name" => "Hibernating"], (new JsonPatchDocument())->move("/Name", "/NewPropName"), ["NewPropName" => "Hibernating"]);
    }

    public function testPatchingWithMoveToNestedInSameObject(): void
    {
        $this->assertPatchFails(["Name" => "Hibernating"], (new JsonPatchDocument())->move("/Name", "/Name/CompanyName"), "");
    }

    public function testPatchingWithMoveArrayElementFromIndexToIndex(): void
    {
        $this->assertPatched(
            ["MyArray" => [20, 40, 10, 30]],
            (new JsonPatchDocument())->move("/MyArray/0", "/MyArray/2")->move("/MyArray/0", "/MyArray/3"),
            ["MyArray" => [10, 20, 30, 40]]
        );
    }

    public function testPatchingWithMultipleAddReplace(): void
    {
        $this->assertPatched(
            ["Name" => "Hibernating"],
            (new JsonPatchDocument())->add("/Name", ["City" => "Netanya"])->replace("/Name/City", "Hadera"),
            ["Name" => ["City" => "Hadera"]]
        );
    }

    public function testPatchingWithMultipleAddRemoveObjects(): void
    {
        $address = new User();
        $address->setName("Netanya");

        $this->assertPatched(
            ["Age" => 1],
            (new JsonPatchDocument())->add("/Name", $address)->remove("/Name"),
            ["Age" => 1]
        );
    }

    public function testPatchingWithTestAsSingleOperation(): void
    {
        $this->assertPatchFails(
            ["Name" => "The Wall"],
            (new JsonPatchDocument())->test("/Name", "The Wal"),
            "The current value 'The Wall' is not equal to the test value 'The Wal'"
        );
    }

    public function testPatchingWithTestMultipleTests(): void
    {
        $values = [
            "Id" => null,
            "Float" => 13.5,
            "Long" => 13,
            "String" => "The Wall",
            "Boolean1" => false,
            "Boolean2" => true,
            "Contact" => ["Name" => "Stav"],
        ];

        $patch = (new JsonPatchDocument())->test("/List", $values);
        foreach ($values as $key => $value) {
            if ($key != "Id") {
                $patch->test("/" . $key, $value);
            }
        }

        $document = array_merge($values, ["List" => $values]);
        $this->assertPatched($document, $patch, $document, PatchStatus::NOT_MODIFIED);
    }

    public function testPatchingWithTestAsSingleOperationNumericVsString(): void
    {
        $this->assertPatchFails(
            ["Name" => "1"],
            (new JsonPatchDocument())->test("/Name", 1),
            "The current value '1' is not equal to the test value '1'"
        );
    }

    public function testPatchingWithTestMultipleOperations(): void
    {
        $this->assertPatched(
            ["Name" => "Hibernating", "MyArray" => [1, 2, 5]],
            (new JsonPatchDocument())
                ->replace("/MyArray/1", ["City" => "Netanya"])
                ->replace("/MyArray/1/City", "Hadera")
                ->test("/MyArray", [1, ["City" => "Hadera"], 5]),
            ["Name" => "Hibernating", "MyArray" => [1, ["City" => "Hadera"], 5]]
        );
    }

    public function testPatchingWithTestMultipleOperationsFailure(): void
    {
        $original = ["Name" => "Hibernating", "MyArray" => [1, 2, 5]];

        $store = $this->getDocumentStore();
        try {
            $this->putDocument($store, $original);

            $patch = (new JsonPatchDocument())
                ->replace("/MyArray/1", ["City" => "Netanya"])
                ->replace("/MyArray/1/City", "Hadera")
                ->test("/MyArray", [1, ["City" => "Netanya"], 5]);

            $this->assertSendFails(
                $store,
                new JsonPatchOperation(self::DOCUMENT_ID, $patch),
                "The current value '[1,{\"City\":\"Hadera\"},5]' is not equal to the test value '[1,{\"City\":\"Netanya\"},5]'"
            );

            $this->assertEquals($original, $this->loadDocument($store));
        } finally {
            $store->close();
        }
    }

    public function testPatchingWithDeferSimpleAdd(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Hibernating");
                $session->store($user, "users/1");
                $session->saveChanges();

                $session->advanced()->defer(new JsonPatchCommandData("users/1", (new JsonPatchDocument())->add("/lastName", "Rhinos")));
                $session->saveChanges();

                $this->assertEquals("Rhinos", $user->getLastName());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loaded = $session->load(User::class, "users/1");
                $this->assertEquals("Hibernating", $loaded->getName());
                $this->assertEquals("Rhinos", $loaded->getLastName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testPatchingWithDeferInsertToArray(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDocument($store, ["Name" => "Hibernating", "MyArray" => [1, 2, 3]]);

            $session = $store->openSession();
            try {
                $session->advanced()->defer(new JsonPatchCommandData(self::DOCUMENT_ID, (new JsonPatchDocument())->add("/MyArray/2", ["City" => "Netanya"])));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEquals(["Name" => "Hibernating", "MyArray" => [1, 2, ["City" => "Netanya"], 3]], $this->loadDocument($store));
        } finally {
            $store->close();
        }
    }

    private function assertPatched(array $document, JsonPatchDocument $patch, array $expected, string $status = PatchStatus::PATCHED): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDocument($store, $document);

            /** @var JsonPatchResult $result */
            $result = $store->operations()->send(new JsonPatchOperation(self::DOCUMENT_ID, $patch));
            $this->assertEquals($status, $result->getStatus()->getValue());

            $this->assertEquals($expected, $this->loadDocument($store));
        } finally {
            $store->close();
        }
    }

    private function assertPatchFails(array $document, JsonPatchDocument $patch, string $message): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDocument($store, $document);

            $this->assertSendFails($store, new JsonPatchOperation(self::DOCUMENT_ID, $patch), $message);
        } finally {
            $store->close();
        }
    }

    private function assertSendFails(DocumentStoreInterface $store, JsonPatchOperation $operation, string $message): void
    {
        try {
            $store->operations()->send($operation);
            $this->fail("Expected the JSON patch to fail");
        } catch (RavenException $exception) {
            $this->assertStringContainsString($message, $exception->getMessage());
        }
    }

    private function putDocument(DocumentStoreInterface $store, array $document): void
    {
        $document["@metadata"] = ["@collection" => "Docs"];
        $store->getRequestExecutor()->execute(new PutDocumentCommand(self::DOCUMENT_ID, null, $document));
    }

    private function loadDocument(DocumentStoreInterface $store): array
    {
        $command = GetDocumentsCommand::forSingleDocument(self::DOCUMENT_ID);
        $store->getRequestExecutor()->execute($command);

        $document = $command->getResult()->getResults()[0];
        unset($document["@metadata"]);

        return $document;
    }
}
