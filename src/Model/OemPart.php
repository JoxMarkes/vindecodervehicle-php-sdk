<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class OemPart
{
    public function __construct(
        public readonly string $manufacturer,
        public readonly string $oeNumber,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            manufacturer: (string) ($data['manufacturer'] ?? ''),
            oeNumber: (string) ($data['oe_number'] ?? ''),
        );
    }
}