<?php

namespace App\Service;

use Psr\Cache\InvalidArgumentException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class OpenMeteoClient
{
    private const string FORECAST_URL = 'https://api.open-meteo.com/v1/forecast?latitude=52.52&longitude=13.41&current=temperature_2m&hourly=temperature_2m&forecast_days=1';
    private const int CACHE_TTL_SECONDS = 300; // 5 minutes
    private const string CACHE_KEY = 'open_meteo.forecast';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly CacheInterface $cache,
    ) {
    }

    /**
     * @return array<string, mixed>
     * @throws InvalidArgumentException
     */
    public function getForecast(): array
    {
        return $this->cache->get(self::CACHE_KEY, function (ItemInterface $item): array {
            // Cache for 5 minutes to reduce load across all dashboards.
            $item->expiresAfter(self::CACHE_TTL_SECONDS);

            try {
                return $this->httpClient->request('GET', self::FORECAST_URL)->toArray();
            } catch (
                TransportExceptionInterface          // When a network error occurs
                |ClientExceptionInterface            // On a 4xx when $throw is true
                |RedirectionExceptionInterface       // On a 3xx when $throw is true and the "max_redirects" option has been reached
                |ServerExceptionInterface $exception // On a 5xx when $throw is true
            ) {
                throw new \RuntimeException('Open-Meteo API request failed.', 0, $exception);
            }
        });
    }
}
