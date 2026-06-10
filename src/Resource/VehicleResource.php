<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Resource;

use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;
use VinDecoderVehicle\Sdk\Model\FluidCapacity;
use VinDecoderVehicle\Sdk\Model\OemPartGroup;
use VinDecoderVehicle\Sdk\Model\RepairTime;
use VinDecoderVehicle\Sdk\Model\Vehicle;
use VinDecoderVehicle\Sdk\VinDecoderClient;

final class VehicleResource
{
    public function __construct(
        private readonly VinDecoderClient $client,
    ) {
    }

    public function getById(int $carId): Vehicle
    {
        $this->assertPositiveCarId($carId);

        $response = $this->client->request([
            'carId' => $carId,
            'only' => 1,
        ]);

        if (!is_array($response->data)) {
            throw new InvalidArgumentException('Expected a single vehicle in the API response.');
        }

        return Vehicle::fromArray($response->data);
    }

    /**
     * @return FluidCapacity[]
     */
    public function getFluidCapacities(int $carId): array
    {
        $this->assertPositiveCarId($carId);

        $response = $this->client->request([
            'carId' => $carId,
            'fluids' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): FluidCapacity => FluidCapacity::fromArray($item),
            $response->data,
        );
    }

    /**
     * @return OemPartGroup[]
     */
    public function getOemParts(int $carId): array
    {
        $this->assertPositiveCarId($carId);

        $response = $this->client->request([
            'carId' => $carId,
            'oemParts' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): OemPartGroup => OemPartGroup::fromArray($item),
            $response->data,
        );
    }

    /**
     * @return RepairTime[]
     */
    public function getRepairTimes(int $carId): array
    {
        $this->assertPositiveCarId($carId);

        $response = $this->client->request([
            'carId' => $carId,
            'timeRepair' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): RepairTime => RepairTime::fromArray($item),
            $response->data,
        );
    }

    private function assertPositiveCarId(int $carId): void
    {
        if ($carId <= 0) {
            throw new InvalidArgumentException('carId must be a positive integer.');
        }
    }
}