<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class RepairTime
{
    public function __construct(
        public readonly string $workName,
        public readonly string $partName,
        public readonly string $hours,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            workName: (string) ($data['workname'] ?? ''),
            partName: (string) ($data['partname'] ?? ''),
            hours: (string) ($data['hours'] ?? ''),
        );
    }
}