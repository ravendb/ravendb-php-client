<?php

namespace tests\RavenDB\UnitTest\Exceptions;

use PHPUnit\Framework\TestCase;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\MissingAiAgentParameterException;
use RavenDB\Exceptions\RateLimitException;
use RavenDB\Exceptions\RefusedToAnswerException;
use RavenDB\Exceptions\UnsuccessfulAiRequestException;
use RavenDB\Http\HttpResponse;
use Throwable;

class AiExceptionDispatcherTest extends TestCase
{
    public function testRateLimitExceptionCarriesRetryAfterAndStatusCode(): void
    {
        $exception = self::dispatch("RateLimitException", ["RetryAfter" => "00:00:20"]);

        $this->assertInstanceOf(RateLimitException::class, $exception);
        $this->assertEquals(429, $exception->getStatusCode());
        $this->assertEquals(20000, $exception->getRetryAfter()->toMillis());
    }

    public function testUnsuccessfulAiRequestExceptionParsesStatusCodeNameOrNumber(): void
    {
        $byName = self::dispatch("UnsuccessfulAiRequestException", ["StatusCode" => "BadGateway"]);
        $this->assertInstanceOf(UnsuccessfulAiRequestException::class, $byName);
        $this->assertEquals(502, $byName->getStatusCode());

        $byNumber = self::dispatch("UnsuccessfulAiRequestException", ["StatusCode" => "503"]);
        $this->assertEquals(503, $byNumber->getStatusCode());
    }

    public function testRefusedToAnswerExceptionCarriesRefusalAndFinishReason(): void
    {
        $exception = self::dispatch("RefusedToAnswerException", ["Refusal" => "I can't help", "FinishReason" => "content_filter"]);

        $this->assertInstanceOf(RefusedToAnswerException::class, $exception);
        $this->assertEquals("I can't help", $exception->getRefusal());
        $this->assertEquals("content_filter", $exception->getFinishReason());
    }

    public function testMissingAiAgentParameterExceptionIsDispatched(): void
    {
        $this->assertInstanceOf(MissingAiAgentParameterException::class, self::dispatch("MissingAiAgentParameterException", []));
    }

    private static function dispatch(string $type, array $extra): Throwable
    {
        $json = array_merge([
            "Url" => "/databases/db/ai/agent",
            "Type" => "Raven.Client.Exceptions." . $type,
            "Message" => "message",
            "Error" => "error",
        ], $extra);

        try {
            ExceptionDispatcher::throwException(new HttpResponse(json_encode($json), 500, []));
        } catch (Throwable $e) {
            return $e;
        }

        self::fail("Expected an exception");
    }
}
