<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class Brand
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}