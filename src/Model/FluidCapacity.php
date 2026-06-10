<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class FluidCapacity
{
    public function __construct(
        public readonly string $item,
        public readonly string $qualifier,
        public readonly string $value,
        public readonly string $quantityUnit,
        public readonly string $additionalInfo,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            item: (string) ($data['ItemMPText'] ?? ''),
            qualifier: (string) ($data['QualColTextStr'] ?? ''),
            value: (string) ($data['ValueText'] ?? ''),
            quantityUnit: (string) ($data['ADQuantityTextStr'] ?? ''),
            additionalInfo: (string) ($data['AddTextStr'] ?? ''),
        );
    }
}