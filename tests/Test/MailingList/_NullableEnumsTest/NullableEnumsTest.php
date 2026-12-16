<?php

namespace tests\RavenDB\Test\MailingList\_NullableEnumsTest;

use tests\RavenDB\RemoteTestBase;

class NullableEnumsTest extends RemoteTestBase
{
    public function testCanQueryByEnum(): void
    {
        $model = new ModelWithEnum();
        $model->setCategory(MonitorCategory::Normal->value);

        $this->assertFoundBy($model, "category", MonitorCategory::Normal->value);
    }

    public function testCanQueryByNullableEnum(): void
    {
        $model = new ModelWithEnum();
        $model->setNullableCategory(MonitorCategory::Normal->value);

        $this->assertFoundBy($model, "nullableCategory", MonitorCategory::Normal->value);
    }

    public function testCanQueryByNullableEnumThatIsNull(): void
    {
        $model = new ModelWithEnum();
        $model->setNullableCategory(null);

        $this->assertFoundBy($model, "nullableCategory", null);
    }

    private function assertFoundBy(ModelWithEnum $model, string $field, ?string $value): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store($model);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $fromDb = $session->query(ModelWithEnum::class)
                    ->whereEquals($field, $value)
                    ->toList();

                $this->assertCount(1, $fromDb);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
