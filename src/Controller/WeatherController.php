<?php

namespace App\Controller;

use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    public function __construct(private WeatherUtil $weatherUtil) {}

    #[Route('/weather/{city}', name: 'app_weather')]
    public function city(string $city): Response
    {
        $measurements = $this->weatherUtil->getWeatherForCountryAndCity('PL', $city);

        return $this->render('weather/city.html.twig', [
            'location' => ['city' => $city],
            'measurements' => $measurements,
        ]);
    }
}
