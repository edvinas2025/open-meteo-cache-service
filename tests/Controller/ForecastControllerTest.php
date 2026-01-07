<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Service\OpenMeteoClient;
use PHPUnit\Framework\MockObject\Exception;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ForecastControllerTest extends WebTestCase
{
    /**
     * @throws Exception
     */
    public function testForecastEndpointReturnsPayload(): void
    {
        $client = self::createClient();

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->willReturn(['current' => ['temperature_2m' => 12.3]]);

        $service = new OpenMeteoClient(
            $this->createStub(HttpClientInterface::class),
            $cache
        );

        static::getContainer()->set(OpenMeteoClient::class, $service);

        $client->request('GET', '/forecast');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'application/json');
        self::assertJson($client->getResponse()->getContent());
    }

    public function testForecastEndpointReturnsBadGatewayOnFailure(): void
    {
        $client = self::createClient();

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->willThrowException(new \RuntimeException('Open-Meteo API request failed.'));

        $service = new OpenMeteoClient(
            $this->createStub(HttpClientInterface::class),
            $cache
        );

        static::getContainer()->set(OpenMeteoClient::class, $service);

        $client->request('GET', '/forecast');

        self::assertResponseStatusCodeSame(502);
        self::assertJson($client->getResponse()->getContent());
    }
}
