<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class Variant
{
    public function __construct(
        public readonly string $typeName,
        public readonly string $typeYears,
        public readonly string $fullTitle,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            typeName: (string) ($data['typeName'] ?? ''),
            typeYears: (string) ($data['typeYears'] ?? ''),
            fullTitle: (string) ($data['fullTitle'] ?? ''),
        );
    }
}