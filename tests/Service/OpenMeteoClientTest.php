<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\OpenMeteoClient;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class OpenMeteoClientTest extends KernelTestCase
{
    public function testForecastIsCachedWithinTtl(): void
    {
        $payload = ['current' => ['temperature_2m' => 12.3]];
        $callCount = 0;

        $httpClient = new MockHttpClient(function () use (&$callCount, $payload): MockResponse {
            ++$callCount;

            return new MockResponse(
                json_encode($payload, JSON_THROW_ON_ERROR),
                ['response_headers' => ['content-type: application/json']]
            );
        });

        static::getContainer()->set(HttpClientInterface::class, $httpClient);
        $client = static::getContainer()->get(OpenMeteoClient::class);

        $first = $client->getForecast();
        $second = $client->getForecast();

        self::assertSame($payload, $first);
        self::assertSame($payload, $second);
        self::assertSame(1, $callCount);
    }

    public function testOpenMeteoClientForecastFailureThrowsRuntimeException(): void
    {
        $httpClient = new MockHttpClient(
            new MockResponse('Open-Meteo API error', ['http_code' => 500])
        );

        static::getContainer()->set(HttpClientInterface::class, $httpClient);
        $client = static::getContainer()->get(OpenMeteoClient::class);

        $this->expectException(\RuntimeException::class);

        $client->getForecast();
    }
}
