<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class Vehicle
{
    public function __construct(
        public readonly int $carId,
        public readonly string $vin,
        public readonly string $make,
        public readonly string $model,
        public readonly string $year,
        public readonly string $yearEnd,
        public readonly string $description,
        public readonly string $body,
        public readonly string $fuel,
        public readonly string $engine,
        public readonly ?int $cubicCapacityCcm,
        public readonly ?float $cubicCapacityLiters,
        public readonly ?int $powerHpFrom,
        public readonly ?int $powerHpTo,
        public readonly mixed $kwPowerFrom,
        public readonly mixed $kwPowerTo,
        public readonly ?int $cylinder,
        public readonly string $drive,
        public readonly ?int $valves,
        public readonly string $fuelMixtureFormation,
        public readonly string $aspiration,
        public readonly string $cylinderDesign,
        public readonly string $coolingType,
        public readonly string $tonnage,
        public readonly mixed $axleLoadFromKg,
        public readonly mixed $axleLoadToKg,
        public readonly string $axleStyle,
        public readonly string $axleType,
        public readonly string $axleBody,
        public readonly string $axleConfiguration,
        public readonly string $wheelMounting,
        public readonly string $brakeType,
        public readonly string $hmdMfrModelName,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            carId: (int) ($data['carId'] ?? 0),
            vin: (string) ($data['vin'] ?? ''),
            make: (string) ($data['make'] ?? ''),
            model: (string) ($data['model'] ?? ''),
            year: (string) ($data['year'] ?? ''),
            yearEnd: (string) ($data['yearEnd'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            body: (string) ($data['body'] ?? ''),
            fuel: (string) ($data['fuel'] ?? ''),
            engine: (string) ($data['engine'] ?? ''),
            cubicCapacityCcm: self::nullableInt($data['cubicCapacityCcm'] ?? null),
            cubicCapacityLiters: self::nullableFloat($data['cubicCapacityLiters'] ?? null),
            powerHpFrom: self::nullableInt($data['powerHpFrom'] ?? null),
            powerHpTo: self::nullableInt($data['powerHpTo'] ?? null),
            kwPowerFrom: $data['kwPowerFrom'] ?? null,
            kwPowerTo: $data['kwPowerTo'] ?? null,
            cylinder: self::nullableInt($data['cylinder'] ?? null),
            drive: (string) ($data['drive'] ?? ''),
            valves: self::nullableInt($data['valves'] ?? null),
            fuelMixtureFormation: (string) ($data['fuelMixtureFormation'] ?? ''),
            aspiration: (string) ($data['aspiration'] ?? ''),
            cylinderDesign: (string) ($data['cylinderDesign'] ?? ''),
            coolingType: (string) ($data['coolingType'] ?? ''),
            tonnage: (string) ($data['tonnage'] ?? ''),
            axleLoadFromKg: $data['axleLoadFromKg'] ?? null,
            axleLoadToKg: $data['axleLoadToKg'] ?? null,
            axleStyle: (string) ($data['axleStyle'] ?? ''),
            axleType: (string) ($data['axleType'] ?? ''),
            axleBody: (string) ($data['axleBody'] ?? ''),
            axleConfiguration: (string) ($data['axleConfiguration'] ?? ''),
            wheelMounting: (string) ($data['wheelMounting'] ?? ''),
            brakeType: (string) ($data['brakeType'] ?? ''),
            hmdMfrModelName: (string) ($data['hmdMfrModelName'] ?? ''),
        );
    }

    public function getFullName(): string
    {
        return trim(sprintf('%s %s %s', $this->make, $this->model, $this->description));
    }

    private static function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private static function nullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }
}