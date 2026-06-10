<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Http;

interface HttpClientInterface
{
    /**
     * @param array<string, scalar|null> $query
     * @return array{status: int, body: string}
     */
    public function get(string $url, array $query = []): array;
}