<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Tests;

use PHPUnit\Framework\TestCase;
use VinDecoderVehicle\Sdk\Exception\ApiException;
use VinDecoderVehicle\Sdk\Exception\AuthenticationException;
use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;
use VinDecoderVehicle\Sdk\VinDecoderClient;

final class VinDecoderClientTest extends TestCase
{
    public function testDecodeVinReturnsVehicle(): void
    {
        $http = new MockHttpClient();
        $http->queue(200, [
            'success' => true,
            'timestamp' => '2025-07-02T22:37:25+00:00',
            'api_version' => '2.0',
            'data' => [
                'carId' => 55565,
                'vin' => '',
                'make' => 'BMW',
                'model' => '3 Coupe (E92)',
                'year' => '2007',
                'yearEnd' => '2013',
                'description' => '316 i',
                'body' => 'Coupe',
                'fuel' => 'Petrol',
                'engine' => 'Petrol Engine',
                'cubicCapacityCcm' => 1599,
                'cubicCapacityLiters' => 1.6,
                'powerHpFrom' => 122,
                'powerHpTo' => 122,
                'kwPowerFrom' => '',
                'kwPowerTo' => 90,
                'cylinder' => 4,
                'drive' => 'Rear Wheel Drive',
                'valves' => 4,
                'fuelMixtureFormation' => 'Direct Injection',
                'aspiration' => '',
                'cylinderDesign' => '',
                'coolingType' => '',
                'tonnage' => '',
                'axleLoadFromKg' => '',
                'axleLoadToKg' => '',
                'axleStyle' => '',
                'axleType' => '',
                'axleBody' => '',
                'axleConfiguration' => '',
                'wheelMounting' => '',
                'brakeType' => '',
                'hmdMfrModelName' => '',
            ],
        ]);

        $client = new VinDecoderClient('demo-user', 'demo-key', $http);
        $vehicle = $client->vin()->decode('WF0GXXGAJ69C71882');

        $this->assertSame(55565, $vehicle->carId);
        $this->assertSame('BMW', $vehicle->make);
        $this->assertSame('3 Coupe (E92)', $vehicle->model);
        $this->assertSame('BMW 3 Coupe (E92) 316 i', $vehicle->getFullName());
    }

    public function testDecodeAllReturnsMultipleVehicles(): void
    {
        $http = new MockHttpClient();
        $http->queue(200, [
            'success' => true,
            'timestamp' => '2025-07-02T22:40:18+00:00',
            'api_version' => '2.0',
            'data' => [
                ['carId' => 1, 'make' => 'RENAULT', 'model' => 'A', 'vin' => '', 'year' => '2004', 'yearEnd' => '2008', 'description' => '', 'body' => '', 'fuel' => '', 'engine' => '', 'drive' => '', 'fuelMixtureFormation' => '', 'aspiration' => '', 'cylinderDesign' => '', 'coolingType' => '', 'tonnage' => '', 'axleStyle' => '', 'axleType' => '', 'axleBody' => '', 'axleConfiguration' => '', 'wheelMounting' => '', 'brakeType' => '', 'hmdMfrModelName' => ''],
                ['carId' => 2, 'make' => 'RENAULT', 'model' => 'B', 'vin' => '', 'year' => '2005', 'yearEnd' => '2009', 'description' => '', 'body' => '', 'fuel' => '', 'engine' => '', 'drive' => '', 'fuelMixtureFormation' => '', 'aspiration' => '', 'cylinderDesign' => '', 'coolingType' => '', 'tonnage' => '', 'axleStyle' => '', 'axleType' => '', 'axleBody' => '', 'axleConfiguration' => '', 'wheelMounting' => '', 'brakeType' => '', 'hmdMfrModelName' => ''],
            ],
        ]);

        $client = new VinDecoderClient('demo-user', 'demo-key', $http);
        $vehicles = $client->vin()->decodeAll('WF0GXXGAJ69C71882');

        $this->assertCount(2, $vehicles);
        $this->assertSame(1, $vehicles[0]->carId);
        $this->assertSame(2, $vehicles[1]->carId);
    }

    public function testListBrands(): void
    {
        $http = new MockHttpClient();
        $http->queue(200, [
            'success' => true,
            'timestamp' => '2025-07-02T22:55:17+00:00',
            'api_version' => '2.0',
            'data' => [
                ['name' => 'BMW', 'slug' => 'bmw'],
                ['name' => 'AUDI', 'slug' => 'audi'],
            ],
        ]);

        $client = new VinDecoderClient('demo-user', 'demo-key', $http);
        $brands = $client->catalog()->listBrands();

        $this->assertCount(2, $brands);
        $this->assertSame('bmw', $brands[0]->slug);
    }

    public function testInvalidVinThrows(): void
    {
        $client = new VinDecoderClient('demo-user', 'demo-key', new MockHttpClient());

        $this->expectException(InvalidArgumentException::class);
        $client->vin()->decode('ABC');
    }

    public function testAuthenticationFailureThrows(): void
    {
        $http = new MockHttpClient();
        $http->queue(401, [
            'success' => false,
            'message' => 'Invalid credentials',
        ]);

        $client = new VinDecoderClient('bad-user', 'bad-key', $http);

        $this->expectException(AuthenticationException::class);
        $client->catalog()->listBrands();
    }

    public function testApiFailureThrows(): void
    {
        $http = new MockHttpClient();
        $http->queue(200, [
            'success' => false,
            'message' => 'Quota exceeded',
        ]);

        $client = new VinDecoderClient('demo-user', 'demo-key', $http);

        $this->expectException(ApiException::class);
        $client->catalog()->listBrands();
    }
}