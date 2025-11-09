<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'api_weather', methods: ['GET'])]
    public function index(
        #[MapQueryParameter('city')] string $city,
        #[MapQueryParameter('country')] string $country
    ): JsonResponse {
        $measurements = $util->getWeather($city, $country);

        return $this->json([
            'city' => $city,
            'country' => $country,
            'measurements'
        ]);
    }

}






