<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class ApiResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly string $timestamp,
        public readonly string $apiVersion,
        public readonly mixed $data,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            success: (bool) ($payload['success'] ?? false),
            timestamp: (string) ($payload['timestamp'] ?? ''),
            apiVersion: (string) ($payload['api_version'] ?? ''),
            data: $payload['data'] ?? null,
        );
    }
}