<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\OpenMeteoClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForecastController extends AbstractController
{
    #[Route('/forecast', name: 'forecast', methods: ['GET'])]
    public function __invoke(OpenMeteoClient $openMeteoClient): JsonResponse
    {
        try {
            $payload = $openMeteoClient->getForecast();
        } catch (\RuntimeException $exception) {
            // Return 502 so callers know the Open-Meteo API service failed.
            return $this->json(
                ['error' => $exception->getMessage()],
                Response::HTTP_BAD_GATEWAY
            );
        }

        return $this->json($payload);
    }
}
