<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Resource;

use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;
use VinDecoderVehicle\Sdk\Model\Engine;
use VinDecoderVehicle\Sdk\Model\Vehicle;
use VinDecoderVehicle\Sdk\VinDecoderClient;

final class VinResource
{
    public function __construct(
        private readonly VinDecoderClient $client,
    ) {
    }

    public function decode(string $vin): Vehicle
    {
        $this->assertValidVin($vin);

        $response = $this->client->request(['vin' => strtoupper($vin)]);

        if (!is_array($response->data)) {
            throw new InvalidArgumentException('Expected a single vehicle in the API response.');
        }

        return Vehicle::fromArray($response->data);
    }

    /**
     * @return Vehicle[]
     */
    public function decodeAll(string $vin): array
    {
        $this->assertValidVin($vin);

        $response = $this->client->request([
            'vin' => strtoupper($vin),
            'allCars' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): Vehicle => Vehicle::fromArray($item),
            $response->data,
        );
    }

    /**
     * @return Engine[]
     */
    public function getEngines(string $vin): array
    {
        $this->assertValidVin($vin);

        $response = $this->client->request([
            'vin' => strtoupper($vin),
            'getEngines' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): Engine => Engine::fromArray($item),
            $response->data,
        );
    }

    private function assertValidVin(string $vin): void
    {
        $normalized = strtoupper(trim($vin));
        $length = strlen($normalized);

        if ($length < 8 || $length > 17) {
            throw new InvalidArgumentException(
                sprintf('VIN must be between 8 and 17 characters. Got %d.', $length),
            );
        }

        if (!preg_match('/^[A-HJ-NPR-Z0-9]+$/', $normalized)) {
            throw new InvalidArgumentException('VIN contains invalid characters.');
        }
    }
}