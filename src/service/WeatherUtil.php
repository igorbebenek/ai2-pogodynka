<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Location;
use App\Entity\Measurement;
use App\Repository\LocationRepository;
use App\Repository\MeasurementRepository;

final class WeatherUtil
{
    public function __construct(
        private MeasurementRepository $measurementRepo,
        private LocationRepository $locationRepo,
    ) {}

    /** @return Measurement[] */
    public function getWeatherForLocation(Location $location): array
    {
        return $this->measurementRepo->createQueryBuilder('m')
            ->andWhere('m.location = :loc')->setParameter('loc', $location)
            ->orderBy('m.date', 'ASC')
            ->getQuery()->getResult();
    }

    /** @return Measurement[] */
    public function getWeatherForCountryAndCity(string $countryCode, string $city): array
    {
        $location = $this->locationRepo->findOneBy([
            'city' => $city,
        ]);

        if (!$location) {
            return [];
        }

        return $this->getWeatherForLocation($location);
    }
}
