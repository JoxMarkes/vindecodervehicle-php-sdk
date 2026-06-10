<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class Engine
{
    /**
     * @param array<string, mixed> $engineDetails
     */
    public function __construct(
        public readonly string $brand,
        public readonly string $model,
        public readonly string $description,
        public readonly ?int $kiloWatts,
        public readonly string $from,
        public readonly string $until,
        public readonly array $engineDetails,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            brand: (string) ($data['Brand'] ?? ''),
            model: (string) ($data['Model'] ?? ''),
            description: (string) ($data['Description'] ?? ''),
            kiloWatts: isset($data['kiloWatts']) && $data['kiloWatts'] !== ''
                ? (int) $data['kiloWatts']
                : null,
            from: (string) ($data['From'] ?? ''),
            until: (string) ($data['Until'] ?? ''),
            engineDetails: is_array($data['EngineDetails'] ?? null) ? $data['EngineDetails'] : [],
        );
    }

    public function getEngineCode(): ?string
    {
        return isset($this->engineDetails['EngineCode'])
            ? (string) $this->engineDetails['EngineCode']
            : null;
    }
}