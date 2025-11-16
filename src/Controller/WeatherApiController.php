<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\Measurement;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'api_v1_weather', methods: ['GET'])]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $city,
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter('twig')] ?bool $twig = null,
        WeatherUtil $weatherUtil,
    ): Response {
        $measurements = $weatherUtil->getWeatherForCountryAndCity($country, $city);

        // 🟡 TRYB TWIG
        if ($twig) {
            if ($format === 'csv') {
                return $this->render('weather_api/index.csv.twig', [
                    'city' => $city,
                    'country' => $country,
                    'measurements' => $measurements,
                ]);
            }

            return $this->render('weather_api/index.json.twig', [
                'city' => $city,
                'country' => $country,
                'measurements' => $measurements,
            ]);
        }

        if ($format === 'csv') {
            $lines   = [];
            $lines[] = 'city,country,date,celsius,fahrenheit';

            foreach ($measurements as $m) {
                $lines[] = sprintf(
                    '%s,%s,%s,%s,%s',
                    $city,
                    $country,
                    $m->getDate()->format('Y-m-d'),
                    $m->getCelsius(),
                    $m->getFahrenheit()
                );
            }

            return new Response(
                implode("\n", $lines) . "\n",
                200,
                ['Content-Type' => 'text/plain']
            );
        }


        // 🔵 TRYB RĘCZNY – JSON
        $measurementsArray = array_map(
            fn(Measurement $m) => [
                'date'       => $m->getDate()->format('Y-m-d'),
                'celsius'    => $m->getCelsius(),
                'fahrenheit' => $m->getFahrenheit(),
            ],
            $measurements
        );


        return $this->json([
            'city' => $city,
            'country' => $country,
            'measurements' => $measurementsArray,
        ]);
    }
}
