<?php
declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Measurement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MeasurementTest extends TestCase
{
    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $m = new Measurement();
        $m->setCelsius($celsius);

        self::assertSame($expectedFahrenheit, (string) $m->getFahrenheit());
    }

    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['0.5', '32.9'],
            ['-0.5', '31.1'],
            ['10', '50'],
            ['20', '68'],
            ['37', '98.6'],
            ['-40', '-40'],
            ['15', '59'],
        ];
    }
}
